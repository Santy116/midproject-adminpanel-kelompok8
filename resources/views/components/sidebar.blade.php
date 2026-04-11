<aside class="flex min-h-screen w-80 flex-col bg-slate-800 text-white">
    <div class="border-b border-white/15 px-8 py-7">
        <h2 class="text-3xl font-bold tracking-tight">
            Minimarket <span class="font-medium text-slate-200">Admin</span>
        </h2>
    </div>

    <nav class="flex flex-1 flex-col justify-between px-3 py-6">
        <div class="space-y-2">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Dashboard</span>
            </a>

            <a href="{{ route('produk') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('produk') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Produk</span>
            </a>

            <a href="{{ route('stok-barang') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('stok-barang') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Stok Barang</span>
            </a>

            <a href="{{ route('transaksi') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('transaksi') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Transaksi</span>
            </a>

            <a href="{{ route('laporan') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('laporan') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Laporan</span>
            </a>

            <a href="{{ route('pegawai') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('pegawai') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Pegawai</span>
            </a>

            <a href="{{ route('logout') }}"
               class="flex items-center gap-4 rounded-xl px-6 py-4 text-xl font-medium transition {{ request()->routeIs('logout') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>
