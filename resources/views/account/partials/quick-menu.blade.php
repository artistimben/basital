<aside class="hidden lg:block space-y-6">
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Hızlı Menü</h3>

            <div class="mt-4 space-y-2">
                <a href="{{ route('account.orders.index') }}"
                   class="block px-4 py-3 rounded-md text-sm transition
                   {{ request()->routeIs('account.orders*') ? 'bg-gray-900 text-white dark:bg-gray-900' : 'bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' }}">
                    Siparişlerim
                </a>
                <a href="{{ route('account.payments.index') }}"
                   class="block px-4 py-3 rounded-md text-sm transition
                   {{ request()->routeIs('account.payments*') ? 'bg-gray-900 text-white dark:bg-gray-900' : 'bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' }}">
                    Ödemelerim
                </a>
                <a href="{{ route('account.addresses.index') }}"
                   class="block px-4 py-3 rounded-md text-sm transition
                   {{ request()->routeIs('account.addresses*') ? 'bg-gray-900 text-white dark:bg-gray-900' : 'bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' }}">
                    Adreslerim
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="block px-4 py-3 rounded-md text-sm transition
                   {{ request()->routeIs('profile.edit') ? 'bg-gray-900 text-white dark:bg-gray-900' : 'bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 hover:bg-gray-200 dark:hover:bg-gray-800' }}">
                    Profilim
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">İpucu</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">
                Banka havalesi ile ödeme yaptığınızda ödeme “Beklemede” olarak görünür. Admin ödeme durumunu güncellediğinde “Tamamlandı” olur.
            </p>
        </div>
    </div>
</aside>

