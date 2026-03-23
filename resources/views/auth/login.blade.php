<x-guest-layout wide>
    @php($app = config('app.name'))

    <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-14">
        <div class="lg:col-span-7 space-y-6">
            <x-auth.tabs active="login" />

            <div>
                <h1 class="font-['Outfit',sans-serif] text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Tekrar hoş geldin</h1>
                <p class="mt-1.5 text-sm text-gray-600 sm:text-base">
                    Hesabınla siparişlerini takip et, <span class="font-medium text-gray-800">PC Toplama</span> kayıtlarına ve fırsatlara eriş.
                </p>
            </div>

            <div class="rounded-xl bg-gradient-to-r from-lime-300 via-emerald-400 to-teal-400 px-4 py-3 text-center text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-black/5">
                Üye girişi ile kişisel verilerin ve ödeme bilgilerin şifreli kanaldan korunur.
            </div>

            <x-auth-session-status class="rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200/70" :status="session('status')" />

            @if ($errors->has('social'))
                <p class="rounded-lg bg-amber-50 px-3 py-2 text-center text-xs text-amber-900 ring-1 ring-amber-100">{{ $errors->first('social') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="email" value="E-posta" class="text-gray-700" />
                    <x-auth.text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                                       placeholder="ornek@eposta.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="relative">
                    <x-input-label for="password" value="Şifre" class="text-gray-700" />
                    <div class="relative mt-1.5">
                        <x-auth.text-input id="password" data-password-field
                                           class="!mt-0 pr-12"
                                           type="password" name="password" required autocomplete="current-password" />
                        <button type="button" data-password-toggle="password" tabindex="-1"
                                class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-gray-400 hover:text-gray-300"
                                aria-label="Şifreyi göster">
                            <svg data-icon-show class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg data-icon-hide class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                        <input id="remember_me" type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400" />
                        <span class="text-sm text-gray-600">Beni hatırla</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-orange-600 underline decoration-orange-200 underline-offset-2 hover:text-orange-700"
                           href="{{ route('password.request') }}">
                            Şifrenizi mi unuttunuz?
                        </a>
                    @endif
                </div>

                <button type="submit"
                        class="flex w-full items-center justify-center rounded-xl bg-orange-500 px-4 py-3.5 text-base font-semibold text-white shadow-md shadow-orange-500/25 transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
                    Giriş yap
                </button>
            </form>

            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="bg-white px-4 text-xs font-medium uppercase tracking-wide text-gray-400">veya</span>
                </div>
            </div>

            <x-auth.social-panel />

            <p class="flex flex-wrap items-center justify-center gap-1.5 text-sm text-gray-600">
                Hesabın yok mu?
                <a href="{{ route('register') }}" class="font-semibold text-orange-600 hover:text-orange-700">Ücretsiz üye ol</a>
            </p>
        </div>

        <aside class="lg:col-span-5">
            <div class="h-full rounded-2xl bg-gradient-to-b from-slate-50 to-gray-100/90 p-6 ring-1 ring-gray-200/80 sm:p-8">
                <h2 class="font-['Outfit',sans-serif] text-lg font-bold text-gray-900 sm:text-xl">
                    Neden {{ $app }} hesabı?
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">
                    Giriş yaptığında tüm avantajlar hesabına bağlanır; çıkış yapsan bile verilerin güvende kalır.
                </p>
                <ul class="mt-6 space-y-3 text-sm text-gray-700">
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                        Sipariş durumu ve kargo takibi tek ekranda
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                        Kayıtlı adresler ve hızlı ödeme
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                        Favori ürünler ve stok / fiyat bildirimleri
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                        İade, garanti ve destek taleplerine erişim
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-orange-500"></span>
                        <span><strong class="text-gray-900">PC Toplama Sihirbazı</strong> taslaklarını aç ve düzenle</span>
                    </li>
                </ul>

                <div class="mt-8 flex items-center gap-2 rounded-xl bg-white/80 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200/60">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="font-medium">Güvenli alışveriş — ödemelerin ve verilerin korunur.</span>
                </div>
            </div>
        </aside>
    </div>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-password-toggle');
                var input = document.getElementById(id);
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                var showIcon = btn.querySelector('[data-icon-show]');
                var hideIcon = btn.querySelector('[data-icon-hide]');
                if (showIcon && hideIcon) {
                    showIcon.classList.toggle('hidden', show);
                    hideIcon.classList.toggle('hidden', !show);
                }
            });
        });
    </script>
</x-guest-layout>
