@extends('layouts.app')

@section('page_title', 'Stok Barang')

@section('content')
    <section class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-4xl font-bold text-slate-800">Stok Barang</h2>
            </div>

            <button class="rounded-xl bg-blue-500 px-6 py-4 text-lg font-semibold text-white shadow hover:bg-blue-600">
                Filter
            </button>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="flex items-center rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="text-lg">Search...</span>
                </div>

                <div class="flex items-center rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="text-lg">Search...</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-lg">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="px-6 py-5 font-semibold">ID Produk</th>
                            <th class="px-6 py-5 font-semibold">Nama Produk</th>
                            <th class="px-6 py-5 font-semibold">Kategori</th>
                            <th class="px-6 py-5 font-semibold">Stok Saat Ini</th>
                            <th class="px-6 py-5 font-semibold">Status</th>
                            <th class="px-6 py-5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        <tr>
                            <td class="px-6 py-5 font-semibold">ID1</td>
                            <td class="px-6 py-5">Indomie Goreng</td>
                            <td class="px-6 py-5">Makanan</td>
                            <td class="px-6 py-5">150</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Aman</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Riwayat</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">ID2</td>
                            <td class="px-6 py-5">Aqua 600ml</td>
                            <td class="px-6 py-5">Minuman</td>
                            <td class="px-6 py-5">120</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Aman</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Riwayat</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">ID3</td>
                            <td class="px-6 py-5">Sunlight Cair 800ml</td>
                            <td class="px-6 py-5">Peralatan Rumah</td>
                            <td class="px-6 py-5">20</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-amber-400 px-4 py-2 font-semibold text-white">Hampir Habis</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Riwayat</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">ID4</td>
                            <td class="px-6 py-5">Downy 900ml</td>
                            <td class="px-6 py-5">Peralatan Rumah</td>
                            <td class="px-6 py-5">5</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-red-400 px-4 py-2 font-semibold text-white">Habis</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Riwayat</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">ID5</td>
                            <td class="px-6 py-5">Rinso Bubuk 1.8kg</td>
                            <td class="px-6 py-5">Peralatan Rumah</td>
                            <td class="px-6 py-5">40</td>
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Aman</span>
                            </td>
                            <td class="px-6 py-5">
                                <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Riwayat</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-end">
                <div class="flex items-center overflow-hidden rounded-xl border border-slate-300 text-lg text-slate-600">
                    <span class="px-5 py-3">Sebelumnya</span>
                    <span class="border-l border-slate-300 px-4 py-3">1</span>
                    <span class="border-l border-slate-300 bg-slate-100 px-4 py-3 font-semibold text-blue-600">2</span>
                    <span class="border-l border-slate-300 px-4 py-3">3</span>
                    <span class="border-l border-slate-300 px-5 py-3">Selanjutnya</span>
                </div>
            </div>
        </div>
    </section>
@endsection
