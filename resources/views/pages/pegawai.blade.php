@extends('layouts.app')

@section('page_title', 'Pegawai')

@section('content')
    <section class="space-y-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-4xl font-bold text-slate-800">Pegawai</h2>

            <button class="rounded-xl bg-blue-500 px-6 py-4 text-lg font-semibold text-white shadow hover:bg-blue-600">
                + Tambah Pegawai
            </button>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-5 flex items-center rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                <span class="text-lg">Search...</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-lg">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="px-6 py-5 font-semibold">ID Pegawai</th>
                            <th class="px-6 py-5 font-semibold">Nama</th>
                            <th class="px-6 py-5 font-semibold">Email</th>
                            <th class="px-6 py-5 font-semibold">Jabatan</th>
                            <th class="px-6 py-5 font-semibold">Cabang</th>
                            <th class="px-6 py-5 font-semibold">Status</th>
                            <th class="px-6 py-5 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white text-slate-700">
                        <tr>
                            <td class="px-6 py-5 font-semibold">EMP001</td>
                            <td class="px-6 py-5">Rina Amelia</td>
                            <td class="px-6 py-5">rina.amelia@gmail.com</td>
                            <td class="px-6 py-5">Manager</td>
                            <td class="px-6 py-5">Minimarket A</td>
                            <td class="px-6 py-5"><span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span></td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Edit</button>
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">EMP002</td>
                            <td class="px-6 py-5">Ari Wibowo</td>
                            <td class="px-6 py-5">ari.wibowo@yahoo.com</td>
                            <td class="px-6 py-5">Manager</td>
                            <td class="px-6 py-5">Minimarket B</td>
                            <td class="px-6 py-5"><span class="rounded-lg bg-yellow-400 px-4 py-2 font-semibold text-slate-900">Pending</span></td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Edit</button>
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">EMP003</td>
                            <td class="px-6 py-5">Elisa Sari</td>
                            <td class="px-6 py-5">elisa.sari@gmail.com</td>
                            <td class="px-6 py-5">Manager</td>
                            <td class="px-6 py-5">Minimarket A</td>
                            <td class="px-6 py-5"><span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span></td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Edit</button>
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">EMP004</td>
                            <td class="px-6 py-5">Budi Hartono</td>
                            <td class="px-6 py-5">budi.hartono@hotmail.com</td>
                            <td class="px-6 py-5">Manager</td>
                            <td class="px-6 py-5">Minimarket C</td>
                            <td class="px-6 py-5"><span class="rounded-lg bg-red-400 px-4 py-2 font-semibold text-white">Dibatalkan</span></td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Edit</button>
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Hapus</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-5 font-semibold">EMP005</td>
                            <td class="px-6 py-5">Tini Rahmawati</td>
                            <td class="px-6 py-5">tini.rahmawati@outlook.com</td>
                            <td class="px-6 py-5">Manager</td>
                            <td class="px-6 py-5">Minimarket D</td>
                            <td class="px-6 py-5"><span class="rounded-lg bg-green-500 px-4 py-2 font-semibold text-white">Selesai</span></td>
                            <td class="px-6 py-5">
                                <div class="flex gap-2">
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Edit</button>
                                    <button class="rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white">Hapus</button>
                                </div>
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
