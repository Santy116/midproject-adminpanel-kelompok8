@extends('layouts.app')

@section('content')
    <section class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
        <p class="mt-1 text-sm text-gray-500">
            Halaman utama admin panel minimarket.
        </p>
    </section>

    <section class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total Produk</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">128</h3>
            <p class="mt-2 text-sm text-gray-500">Data produk terdaftar</p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Transaksi Hari Ini</p>
            <h3 class="mt-2 text-3xl font-bold text-gray-800">57</h3>
            <p class="mt-2 text-sm text-gray-500">Transaksi aktif hari ini</p>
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
@endsection