<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — The Village</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-slate-800 antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar Kiri --}}
        <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0">
            <div>
                <div class="px-6 py-5 border-b border-slate-100">
                    <div class="text-lg font-extrabold tracking-tight text-[#D9531E]">THE VILLAGE</div>
                    <div class="text-xs text-slate-400 font-medium">Admin Dashboard</div>
                </div>

                <nav class="p-4 space-y-1 text-sm font-medium">
                    <a href="{{ url('/admin/tiket') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('admin/tiket*') ? 'bg-[#FFF3ED] text-[#D9531E] font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>🎟️</span>
                        <span>Kelola Tiket</span>
                    </a>
                    <a href="{{ url('/admin/area-wisata') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('admin/area-wisata*') ? 'bg-[#FFF3ED] text-[#D9531E] font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>🏞️</span>
                        <span>Area Wisata</span>
                    </a>
                    <a href="{{ url('/admin/faq') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->is('admin/faq*') ? 'bg-[#FFF3ED] text-[#D9531E] font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>❓</span>
                        <span>FAQ</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-100 text-xs text-slate-400">
                Panel Admin • The Village Purwokerto
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Topbar --}}
            <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between">
                <h1 class="text-base font-semibold text-slate-800">@yield('page_title', 'Kelola Tiket')</h1>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <div class="text-sm font-semibold text-slate-800">Admin Utama</div>
                        <div class="text-xs text-slate-400">Administrator</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#D9531E] text-white flex items-center justify-center font-bold text-sm">
                        A
                    </div>
                </div>
            </header>

            {{-- Konten --}}
            <main class="flex-1 p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <div class="font-semibold mb-1">Periksa kembali input berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>