@extends('layouts.app')

@section('page_title', 'Logout')

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center">
        <div class="w-full max-w-2xl rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-slate-200">
            <div class="mx-auto mb-8 flex h-32 w-32 items-center justify-center rounded-full bg-slate-100">
                <span class="text-6xl text-slate-700">⏻</span>
            </div>

            <h2 class="text-5xl font-bold text-slate-800">Konfirmasi Logout</h2>
            <p class="mx-auto mt-6 max-w-xl text-2xl leading-relaxed text-slate-500">
                Anda akan keluar dari akun admin dan diarahkan ke halaman login.
            </p>

            <div class="mt-10 flex justify-center gap-5">
                <button class="rounded-xl border border-slate-300 bg-slate-100 px-8 py-4 text-2xl font-semibold text-slate-800 hover:bg-slate-200">
                    Batal
                </button>
                <button class="rounded-xl bg-red-500 px-8 py-4 text-2xl font-semibold text-white hover:bg-red-600">
                    Ya, Logout
                </button>
            </div>
        </div>
    </section>
@endsection
