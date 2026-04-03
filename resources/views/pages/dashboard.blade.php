@extends('layouts.app')

@section('content')
    <section class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan utama aktivitas minimarket hari ini.
        </p>
    </section>

    <section class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Produk</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">128</h3>
            <p class="mt-2 text-sm text-gray-500">Produk aktif di sistem</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">57</h3>
            <p class="mt-2 text-sm text-gray-500">Total transaksi tercatat</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Stok Menipis</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">14</h3>
            <p class="mt-2 text-sm text-gray-500">Produk perlu restock</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Cabang Aktif</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">5</h3>
            <p class="mt-2 text-sm text-gray-500">Cabang operasional</p>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="xl:col-span-2 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Aktivitas Terbaru</h3>
                <span class="text-sm text-gray-400">Hari ini</span>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3">
                    <p class="text-sm text-gray-700">Transaksi cabang Bandung berhasil diproses</p>
                    <span class="text-xs text-gray-400">08:15</span>
                </div>
                <div class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3">
                    <p class="text-sm text-gray-700">Stok minyak goreng diperbarui</p>
                    <span class="text-xs text-gray-400">09:10</span>
                </div>
                <div class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3">
                    <p class="text-sm text-gray-700">Laporan harian cabang Surabaya tersedia</p>
                    <span class="text-xs text-gray-400">10:00</span>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-lg font-semibold text-gray-800">Informasi Cepat</h3>
            <ul class="space-y-3 text-sm text-gray-600">
                <li class="rounded-lg bg-gray-50 px-4 py-3">Supervisor aktif: 3 orang</li>
                <li class="rounded-lg bg-gray-50 px-4 py-3">Kasir bertugas: 8 orang</li>
                <li class="rounded-lg bg-gray-50 px-4 py-3">Gudang aktif: 5 orang</li>
                <li class="rounded-lg bg-gray-50 px-4 py-3">Laporan stok: siap dicetak</li>
            </ul>
        </div>
    </section>
@endsection