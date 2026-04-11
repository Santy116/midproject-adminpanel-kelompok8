@ @extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
    <section class="space-y-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl bg-blue-500 p-6 text-white shadow">
                <p class="text-2xl font-semibold">Total Produk</p>
                <div class="mt-6 border-t border-white/30 pt-4">
                    <h3 class="text-5xl font-bold">120</h3>
                </div>
            </div>

            <div class="rounded-2xl bg-green-500 p-6 text-white shadow">
                <p class="text-2xl font-semibold">Total Transaksi</p>
                <div class="mt-6 border-t border-white/30 pt-4">
                    <h3 class="text-5xl font-bold">350</h3>
                </div>
            </div>

            <div class="rounded-2xl bg-orange-500 p-6 text-white shadow">
                <p class="text-2xl font-semibold">Stok Menipis</p>
                <div class="mt-6 border-t border-white/30 pt-4">
                    <h3 class="text-5xl font-bold">8 Item</h3>
                </div>
            </div>

            <div class="rounded-2xl bg-violet-500 p-6 text-white shadow">
                <p class="text-2xl font-semibold">Total Pendapatan</p>
                <div class="mt-6 border-t border-white/30 pt-4">
                    <h3 class="text-4xl font-bold">Rp 75,000,000</h3>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-3xl font-semibold text-slate-800">Riwayat Transaksi Terbaru</h3>
            </div>

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-xl">
                        <thead class="bg-slate-50 text-slate-700">
                            <tr>
                                <th class="px-6 py-4 font-semibold">ID Transaksi</th>
                                <th class="px-6 py-4 font-semibold">Pembeli</th>
                                <th class="px-6 py-4 font-semibold">Tanggal</th>
                                <th class="px-6 py-4 font-semibold">Total</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                            <tr>
                                <td class="px-6 py-5 font-semibold">#TRX001</td>
                                <td class="px-6 py-5">Budi Santoso</td>
                                <td class="px-6 py-5">2026-04-10</td>
                                <td class="px-6 py-5">Rp 1,200,000</td>
                                <td class="px-6 py-5">
                                    <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-5 font-semibold">#TRX002</td>
                                <td class="px-6 py-5">Siti Aisyah</td>
                                <td class="px-6 py-5">2026-04-09</td>
                                <td class="px-6 py-5">Rp 850,000</td>
                                <td class="px-6 py-5">
                                    <span class="rounded-lg bg-yellow-400 px-4 py-2 font-semibold text-slate-900">Pending</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="px-6 py-5 font-semibold">#TRX003</td>
                                <td class="px-6 py-5">Andi Wijaya</td>
                                <td class="px-6 py-5">2026-04-08</td>
                                <td class="px-6 py-5">Rp 950,000</td>
                                <td class="px-6 py-5">
                                    <span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
