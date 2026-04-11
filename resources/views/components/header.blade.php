<header class="border-b border-slate-200 bg-white px-8 py-5 shadow-sm">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                @yield('page_title', 'Admin Panel')
            </h1>
        </div>

        <div class="flex items-center gap-4">
            <div class="hidden md:block">
                <div class="flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                    <span class="text-base">Search...</span>
                </div>
            </div>

            <div class="relative">
                <button type="button" class="rounded-full p-2 text-slate-700 transition hover:bg-slate-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2a7 7 0 0 0-7 7v3.586L3.293 14.293A1 1 0 0 0 4 16h16a1 1 0 0 0 .707-1.707L19 12.586V9a7 7 0 0 0-7-7Zm0 20a3 3 0 0 0 2.995-2.824L15 19h-6a3 3 0 0 0 3 3Z"/>
                    </svg>
                </button>
                <span class="absolute -right-1 top-0 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs font-semibold text-white">
                    1
                </span>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <div class="h-11 w-11 overflow-hidden rounded-full bg-slate-200">
                    <img
                        src="https://ui-avatars.com/api/?name=Santy+Rahmawati&background=e2e8f0&color=0f172a"
                        alt="Admin"
                        class="h-full w-full object-cover">
                </div>
                <span class="text-lg font-medium text-slate-800">Hadi Kece Badai</span>
            </div>
        </div>
    </div>
</header>
