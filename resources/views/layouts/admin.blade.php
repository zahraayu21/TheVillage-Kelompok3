<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - The Village</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/the-village.css') }}">
    {{-- Tailwind untuk halaman master data (tanpa reset CSS agar tidak merusak the-village.css) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { corePlugins: { preflight: false } }</script>
    @stack('scripts-head')
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <div>
                <div style="padding: 0 10px; display: flex; align-items: center; gap: 12px;">
                    <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village" style="height: 40px; width: auto; border-radius: 50%; object-fit: cover;">
                    <div>
                        <div class="brand-title">THE VILLAGE</div>
                        <div class="brand-sub">Admin Dashboard</div>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span>
                        <img src="{{ asset('images/admin/dashboard.png') }}"
                             alt="Dashboard"
                             class="w-5 h-5 object-contain">
                        </span> Dashboard
                    </a>
                    <a href="{{ route('admin.pesanan.index') }}" class="nav-item {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                        <span>
                        <img src="{{ asset('images/admin/pesanan.png') }}"
                             alt="Pesanan"
                             class="w-5 h-5 object-contain">
                        </span> Pesanan
                    </a>
                    <a href="{{ route('admin.validasi.index') }}" class="nav-item {{ request()->routeIs('admin.validasi.*') ? 'active' : '' }}">
                        <span>
                        <img src="{{ asset('images/admin/icon.png') }}"
                             alt="Validasi"
                             class="w-5 h-5 object-contain">
                        </span> Tiket User
                    </a>
                    <a href="{{ route('admin.tiket.index') }}" class="nav-item {{ request()->routeIs('admin.tiket.*') ? 'active' : '' }}">
                        <span>
                        <img src="{{ asset('images/admin/icon.png') }}"
                             alt="Tiket"
                             class="w-5 h-5 object-contain">
                        </span> Kelola Tiket
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="nav-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <span>
                        <img src="{{ asset('images/admin/laporan.png') }}"
                             alt="Laporan"
                             class="w-5 h-5 object-contain">
                        </span> Laporan
                    </a>
                </nav>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="nav-item nav-logout">
                    <span>↪</span> Keluar
                </button>
            </form>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-title">
                    @hasSection('topbar_title')
                        @yield('topbar_title')
                    @else
                        @yield('page_title', 'Dashboard')
                    @endif
                </div>
                <div class="admin-profile">
                    <img src="{{ asset('images/logo-the-village.jpeg') }}" alt="Logo The Village" style="height: 36px; width: auto; border-radius: 999px; object-fit: cover;">
                    <div>
                        <div style="font-size: 13px; font-weight: 700;">{{ Auth::guard('admin')->user()->nama_admin ?? 'Admin Utama' }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ Auth::guard('admin')->user()->jabatan ?? 'Administrator' }}</div>
                    </div>
                </div>
            </header>

            <main class="content-body">
                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-danger">
                        <div style="font-weight: 700; margin-bottom: 4px;">Periksa kembali input berikut:</div>
                        <ul style="margin: 0; padding-left: 18px;">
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

    @stack('scripts')
</body>
</html>