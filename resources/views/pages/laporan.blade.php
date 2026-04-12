@extends('layouts.app')

@section('page_title', 'Laporan')

@section('content')
    <section class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-4xl font-bold text-slate-800">Laporan</h2>

            <button class="rounded-xl bg-blue-500 px-6 py-4 text-lg font-semibold text-white shadow hover:bg-blue-600">
                Export
            </button>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                    Pilih Periode
                </div>
                <div class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                    Filter Laporan
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-lg">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="px-6 py-5 font-semibold">ID Laporan</th>
                            <th class="px-6 py-5 font-semibold">Jenis</th>
                            <th class="px-6 py-5 font-semibold">Periode</th>
                            <th class="px-6 py-5 font-semibold">Total</th>
                            <th class="px-6 py-5 font-semibold">Status</th>
                            <th class="px-6 py-5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        <tr>
                            <td class="px-6 py-5 font-semibold">LAP001</td>
                            <td class="px-6 py-5">Penjualan</td>
                            <td class="px-6 py-5">April 2026</td>
                            <td class="px-6 py-5">Rp 25.000.000</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Detail</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">LAP002</td>
                            <td class="px-6 py-5">Stok Barang</td>
                            <td class="px-6 py-5">April 2026</td>
                            <td class="px-6 py-5">120 Produk</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-yellow-400 px-4 py-2 font-semibold text-slate-900">Proses</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Detail</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">LAP003</td>
                            <td class="px-6 py-5">Pendapatan</td>
                            <td class="px-6 py-5">Maret 2026</td>
                            <td class="px-6 py-5">Rp 19.500.000</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Detail</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection