<aside class="w-56 bg-blue-900 text-white flex flex-col">

    {{-- LOGO --}}
    <div class="p-4 border-b border-black/20">
        <h1 class="text-xl font-bold">Mini POS</h1>
        <p class="text-sm text-blue-200">
            Admin Dashboard
        </p>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 py-0 space-y-0">

        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3
           {{ request()->routeIs('dashboard') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Dashboard
        </a>

        <a href="{{ route('categories.index') }}"
           class="block px-4 py-3 
            {{ request()->routeIs('categories.*') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Kategori
        </a>

        <a href="{{ route('products.index') }}"
           class="block px-4 py-3 {{ request()->routeIs('products.*') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Produk
        </a>

        <a href="{{ route('customers.index') }}"
           class="block px-4 py-3 {{ request()->routeIs('customers.*') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Pelanggan
        </a>

        <a href="{{ route('transactions.index') }}"
           class="block px-4 py-3 {{ request()->routeIs('transactions.*') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Transaksi
        </a>

        <a href="{{ route('reports.index') }}"
           class="block px-4 py-3 {{ request()->routeIs('reports.*') ? 'bg-black/50 text-white font-bold' : 'hover:bg-black/20'}}">
            Laporan
        </a>

    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t border-black/20">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="w-full bg-red-500 hover:bg-red-600 px-4 py-2 rounded">
                Logout
            </button>
        </form>

    </div>

</aside>