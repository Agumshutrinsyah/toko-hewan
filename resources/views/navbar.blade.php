
<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <div class="flex flex-wrap items-center justify-between gap-4">

            <!-- Logo dan Nama Toko -->
            <a href="{{ route('products.index') }}"
               class="flex items-center gap-3 no-underline">

                <div class="w-11 h-11 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">
                    TH
                </div>

                <div>
                    <h1 class="text-lg font-bold text-gray-800 leading-tight">
                        TOKO HEWAN
                    </h1>
                    <p class="text-xs text-gray-500">
                        Sistem Penjualan dan Persediaan
                    </p>
                </div>
            </a>

            <!-- Menu Navigasi -->
            <div class="flex flex-wrap items-center gap-2">

                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition
                   {{ request()->routeIs('products.*')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    Data Produk
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition
                   {{ request()->routeIs('transactions.index')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    Transaksi
                </a>

                <a href="{{ route('transactions.history') }}"
                   class="px-4 py-2 rounded-lg text-sm font-semibold transition
                   {{ request()->routeIs('transactions.history')
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    Riwayat
                </a>

            </div>

            <!-- Tombol Keluar -->
            <form action="{{ route('logout') }}"
                  method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                @csrf

                <button type="submit"
                        class="px-4 py-2 rounded-lg border border-red-200
                               text-red-600 text-sm font-semibold
                               hover:bg-red-50 transition">
                    Keluar
                </button>
            </form>

        </div>
    </div>
</nav>
