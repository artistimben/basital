<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Adreslerim
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
                <div class="text-sm text-gray-600 dark:text-gray-300">
                    Kayıtlı teslimat adreslerinizi yönetin
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('account.index') }}"
                       class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded-md text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                        Hesabım
                    </a>
                    <a href="{{ route('account.orders.index') }}"
                       class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-800 rounded-md text-sm hover:bg-gray-200 dark:hover:bg-gray-700 transition">
                        Siparişlerim
                    </a>
                    <a href="{{ route('account.addresses.create') }}"
                       class="inline-flex items-center px-3 py-2 bg-gray-900 text-white rounded-md text-sm hover:bg-gray-800 transition">
                        + Adres Ekle
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="mb-4 bg-green-600 text-white px-4 py-3 rounded-lg text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($addresses->count() === 0)
                        <div class="py-10 text-center text-gray-500 dark:text-gray-400">
                            Henüz kayıtlı adresiniz yok.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($addresses as $a)
                                <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-700">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <div class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                                    Teslimat Adresi
                                                </div>
                                                @if($a->is_default)
                                                    <span class="inline-flex items-center px-2 py-1 text-xs rounded-full bg-gaming-500/20 text-gaming-500 border border-gaming-500/40">
                                                        Varsayılan
                                                    </span>
                                                @endif
                                            </div>
                                            @if($a->label)
                                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    Etiket: {{ $a->label }}
                                                </div>
                                            @endif
                                            <div class="mt-2 text-sm text-gray-700 dark:text-gray-200 whitespace-pre-line">
                                                {{ $a->shipping_address }}
                                            </div>
                                            @if($a->phone)
                                                <div class="mt-3 text-xs text-gray-600 dark:text-gray-300">
                                                    Telefon: <span class="font-medium">{{ $a->phone }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex gap-2">
                                            <a href="{{ route('account.addresses.edit', $a) }}"
                                               class="inline-flex items-center px-3 py-2 rounded-md text-sm bg-gray-900 text-white hover:bg-gray-800 transition">
                                                Düzenle
                                            </a>

                                            <form action="{{ route('account.addresses.destroy', $a) }}" method="POST"
                                                  onsubmit="return confirm('Bu adresi silmek istiyor musunuz?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-2 rounded-md text-sm bg-red-600 text-white hover:bg-red-700 transition">
                                                    Sil
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $addresses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

