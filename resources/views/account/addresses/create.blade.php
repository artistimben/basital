<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Adres Ekle
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('account.addresses.store') }}" class="space-y-4">
                        @csrf
                        @if(!empty($then) && $then === 'cart')
                            <input type="hidden" name="then" value="cart">
                        @endif

                        <div>
                            <x-input-label for="label" value="Etiket (opsiyonel)" />
                            <x-text-input id="label" name="label" type="text" class="block mt-1 w-full" :value="old('label')" />
                            @error('label')
                                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="shipping_address" value="Teslimat Adresi" />
                            <textarea id="shipping_address"
                                      name="shipping_address"
                                      rows="4"
                                      class="block mt-1 w-full bg-gray-900 border border-gray-700 text-white rounded-lg px-4 py-2 focus:outline-none focus:border-gaming-500 transition"
                                      placeholder="Mahalle, Cadde, No, İl/İlçe">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <x-input-label for="phone" value="Telefon" />
                            <x-text-input id="phone" name="phone" type="text" class="block mt-1 w-full" :value="old('phone')" />
                            @error('phone')
                                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <input id="is_default" name="is_default" type="checkbox" value="1" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ old('is_default') ? 'checked' : '' }}>
                            <label for="is_default" class="text-sm text-gray-700 dark:text-gray-300">
                                Varsayılan adres olsun
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-md text-sm hover:bg-gray-800 transition">
                                Kaydet
                            </button>
                            <a href="{{ ($then ?? null) === 'cart' ? route('cart.index') : route('account.addresses.index') }}"
                               class="inline-flex items-center px-4 py-2 ml-2 bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 rounded-md text-sm hover:bg-gray-200 dark:hover:bg-gray-800 transition">
                                Vazgeç
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

