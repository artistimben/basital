<?php

namespace App\Support;

class SocialLoginConfig
{
    /** @var list<string> */
    public const PROVIDERS = ['google', 'facebook', 'github', 'twitter'];

    public static function isConfigured(string $provider): bool
    {
        $c = config('services.'.$provider, []);

        return filled($c['client_id'] ?? null) && filled($c['client_secret'] ?? null);
    }

    /**
     * @return list<string>
     */
    public static function configuredProviders(): array
    {
        return array_values(array_filter(
            self::PROVIDERS,
            fn (string $p) => self::isConfigured($p)
        ));
    }

    public static function hasAnyConfigured(): bool
    {
        return self::configuredProviders() !== [];
    }
}
