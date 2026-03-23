<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\SocialLoginConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class SocialAuthController extends Controller
{
    /** @var list<string> */
    private const PROVIDERS = ['google', 'facebook', 'github', 'twitter'];

    public function redirectToProvider(string $provider): RedirectResponse
    {
        $provider = strtolower($provider);
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if (! SocialLoginConfig::isConfigured($provider)) {
            return $this->socialErrorRedirect($this->notConfiguredMessage($provider));
        }

        $redirectUri = $this->callbackUrl($provider);

        $driver = Socialite::driver($provider)
            ->stateless()
            ->redirectUrl($redirectUri);

        if ($provider === 'github') {
            $driver = $driver->scopes(['user:email']);
        }
        if ($provider === 'facebook') {
            $driver = $driver->scopes(['email']);
        }

        return $driver->redirect();
    }

    public function handleCallback(string $provider): RedirectResponse
    {
        $provider = strtolower($provider);
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        if (! SocialLoginConfig::isConfigured($provider)) {
            return $this->socialErrorRedirect($this->notConfiguredMessage($provider));
        }

        $redirectUri = $this->callbackUrl($provider);

        try {
            $socialUser = Socialite::driver($provider)
                ->stateless()
                ->redirectUrl($redirectUri)
                ->user();
        } catch (InvalidStateException $e) {
            Log::warning('Socialite invalid state', ['provider' => $provider, 'message' => $e->getMessage()]);

            return $this->socialErrorRedirect('Oturum doğrulanamadı. Lütfen tekrar deneyin.');
        } catch (Throwable $e) {
            Log::warning('Socialite callback failed', [
                'provider' => $provider,
                'message' => $e->getMessage(),
            ]);

            return $this->socialErrorRedirect(
                'Sosyal giriş tamamlanamadı. Geliştirici konsolundaki yönlendirme adresinin şu URL ile birebir eşleştiğinden emin olun: '.$redirectUri
            );
        }

        $email = $socialUser->getEmail();
        if (! $email) {
            return $this->socialErrorRedirect(
                ucfirst($provider).' hesabınızda paylaşılmış bir e-posta bulunamadı. Sağlayıcı ayarlarından e-posta iznini kontrol edin.'
            );
        }

        $socialId = (string) $socialUser->getId();
        $name = $socialUser->getName() ?: explode('@', $email)[0];
        $avatar = $socialUser->getAvatar();

        $user = User::query()
            ->where('provider', $provider)
            ->where('provider_id', $socialId)
            ->first();

        if (! $user) {
            $user = User::query()->where('email', $email)->first();

            if ($user) {
                $user->update([
                    'name' => $name,
                    'provider' => $provider,
                    'provider_id' => $socialId,
                    'avatar' => $avatar,
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            } else {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt(Str::random(32)),
                    'phone' => null,
                    'role' => 'user',
                    'provider' => $provider,
                    'provider_id' => $socialId,
                    'avatar' => $avatar,
                    'email_verified_at' => now(),
                ]);
            }
        } else {
            $user->update([
                'name' => $name,
                'email' => $email,
                'avatar' => $avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function callbackUrl(string $provider): string
    {
        $url = config('services.'.$provider.'.redirect');

        return is_string($url) && $url !== '' ? $url : route('social.callback', ['provider' => $provider], absolute: true);
    }

    private function notConfiguredMessage(string $provider): string
    {
        $hints = [
            'facebook' => 'FACEBOOK_CLIENT_ID, FACEBOOK_CLIENT_SECRET ve FACEBOOK_REDIRECT_URI',
            'google' => 'GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET ve GOOGLE_REDIRECT_URI',
            'github' => 'GITHUB_CLIENT_ID, GITHUB_CLIENT_SECRET ve GITHUB_REDIRECT_URI',
            'twitter' => 'TWITTER_CLIENT_ID, TWITTER_CLIENT_SECRET ve TWITTER_REDIRECT_URI',
        ];

        $keys = $hints[$provider] ?? 'CLIENT_ID, CLIENT_SECRET ve REDIRECT_URI';

        return "Bu anahtarlar sadece senin geliştirici hesabında oluşturulur (ben üretemem). `.env` içine {$keys} ekleyin. Sağlayıcı konsolundaki yönlendirme adresi şununla birebir aynı olmalı: ".$this->callbackUrl($provider);
    }

    private function socialErrorRedirect(string $message): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['social' => $message]);
    }
}
