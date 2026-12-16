<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'INVENTORY' }} - Sistem Informasi Inventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f4f6f9] text-[#1e293b] antialiased">
@php
    $menus = [
        ['num' => 1,  'label' => 'Login dan Autentikasi',  'route' => 'auth.index',        'active' => request()->routeIs('auth.*')],
        ['num' => 2,  'label' => 'Dashboard',              'route' => 'dashboard',           'active' => request()->routeIs('dashboard')],
        ['num' => 3,  'label' => 'Manajemen Pengguna',     'route' => 'users.index',         'active' => request()->routeIs('users.*')],
        ['num' => 4,  'label' => 'Master Data Barang',     'route' => 'items.index',         'active' => request()->routeIs('items.*')],
        ['num' => 5,  'label' => 'Kategori Barang',        'route' => 'categories.index',    'active' => request()->routeIs('categories.*')],
        ['num' => 6,  'label' => 'Satuan Barang',          'route' => 'units.index',         'active' => request()->routeIs('units.*')],
        ['num' => 7,  'label' => 'Data Supplier',          'route' => 'suppliers.index',     'active' => request()->routeIs('suppliers.*')],
        ['num' => 8,  'label' => 'Data Lokasi/Gudang',     'route' => 'locations.index',     'active' => request()->routeIs('locations.*')],
        ['num' => 9,  'label' => 'Transaksi Barang Masuk', 'route' => 'stock-in.index',      'active' => request()->routeIs('stock-in.*')],
        ['num' => 10, 'label' => 'Transaksi Barang Keluar','route' => 'stock-out.index',     'active' => request()->routeIs('stock-out.*')],
        ['num' => 11, 'label' => 'Manajemen Stok',         'route' => 'stock.index',         'active' => request()->routeIs('stock.*')],
        ['num' => 12, 'label' => 'Stock Opname',           'route' => 'opname.index',        'active' => request()->routeIs('opname.*')],
        ['num' => 13, 'label' => 'Laporan',                'route' => 'reports.index',       'active' => request()->routeIs('reports.*')],
        ['num' => 14, 'label' => 'Notifikasi',             'route' => 'notifications.index', 'active' => request()->routeIs('notifications.*')],
        ['num' => 15, 'label' => 'Pengaturan Sistem',      'route' => 'settings.index',      'active' => request()->routeIs('settings.*')],
        ['num' => 16, 'label' => 'Audit Log',              'route' => 'audit-logs.index',    'active' => request()->routeIs('audit-logs.*')],
    ];
    $currentUser = auth()->user();
@endphp

<div class="min-h-screen">
    {{-- Sidebar 16 Modul (Tetap menempel di kiri penuh dari atas ke bawah) --}}
    <aside class="fixed inset-y-0 left-0 z-30 w-60 bg-[#183153] text-white flex flex-col">
        <div class="px-5 py-4 text-sm font-bold tracking-wider uppercase border-b border-white/10 shrink-0">
            INVENTORY
        </div>
        <nav class="flex-1 py-2 text-[13px] space-y-0.5 overflow-y-auto">
            @foreach($menus as $menu)
                @php
                    $url = \Illuminate\Support\Facades\Route::has($menu['route'])
                        ? route($menu['route'])
                        : '#';
                @endphp
                <a href="{{ $url }}"
                   class="block px-5 py-2.5 transition {{ $menu['active'] ? 'bg-[#254b7a] font-semibold text-white' : 'text-slate-200 hover:bg-white/10' }}">
                    {{ $menu['num'] }}. {{ $menu['label'] }}
                </a>
            @endforeach
        </nav>
    </aside>

    {{-- Area Konten Utama (diberi jarak kiri 240px agar tidak tertutup sidebar w-60) --}}
    <div style="margin-left: 240px;" class="min-h-screen flex flex-col">
        {{-- Topbar --}}
        <header class="relative z-20 bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between text-xs text-slate-600">
            <div>
                {{ $breadcrumb ?? 'Beranda / Modul 1' }}
            </div>
            <div class="flex items-center gap-4">
                <span>{{ $currentUser?->role?->name ?? 'Admin' }}</span>
                @if($currentUser)
                    <button type="button" onclick="openLogoutModal()" class="text-slate-600 hover:text-slate-900 font-medium">
                        Keluar
                    </button>
                @else
                    <a href="{{ route('auth.index') }}" class="text-[#23538a] hover:underline font-medium">
                        Masuk
                    </a>
                @endif
            </div>
        </header>

        {{-- Flash Message --}}
        <div class="px-6 pt-4 space-y-2">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-2.5 rounded text-sm">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-300 text-rose-800 px-4 py-2.5 rounded text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Isi Halaman --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>
</div>

{{-- Dialog Konfirmasi Logout --}}
<div id="logoutModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60">
    <div class="bg-white rounded-md shadow-lg border border-slate-200 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Konfirmasi Logout</h3>
        <p class="mt-2 text-sm text-slate-600">Anda yakin ingin keluar dari aplikasi?</p>
        <form id="logoutForm" method="POST" action="{{ route('auth.logout') }}" class="mt-6 flex justify-end gap-3">
            @csrf
            <button type="button" onclick="closeLogoutModal()"
                    class="px-5 py-2 text-sm border border-slate-300 rounded text-slate-700 hover:bg-slate-50">
                Batal
            </button>
            <button type="submit"
                    class="px-5 py-2 text-sm bg-[#23538a] text-white rounded font-medium hover:bg-[#1c4370]">
                Ya, Logout
            </button>
        </form>
    </div>
</div>

{{-- Modal Peringatan Timeout Sesi (15 menit idle -> peringatan 60 detik) --}}
@if($currentUser)
<div id="idleWarningModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60">
    <div class="bg-white rounded-md shadow-lg border border-amber-300 w-full max-w-md p-6">
        <h3 class="text-base font-bold text-slate-900">Sesi Akan Berakhir</h3>
        <p class="mt-2 text-sm text-slate-600">
            Tidak ada aktivitas selama 15 menit. Sesi akan berakhir otomatis dalam
            <span id="idleCountdown" class="font-bold text-rose-600">60</span> detik.
        </p>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" onclick="performAutoLogout()"
                    class="px-4 py-2 text-sm border border-slate-300 rounded text-slate-700 hover:bg-slate-50">
                Logout
            </button>
            <button type="button" onclick="keepSessionAlive()"
                    class="px-4 py-2 text-sm bg-[#23538a] text-white rounded font-medium hover:bg-[#1c4370]">
                Tetap Masuk
            </button>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        const el = document.getElementById('logoutModal');
        el.classList.remove('hidden');
        el.classList.add('flex');
    }
    function closeLogoutModal() {
        const el = document.getElementById('logoutModal');
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    (function () {
        const IDLE_LIMIT_MS = 15 * 60 * 1000; // 15 menit
        const WARNING_SECONDS = 60;          // 60 detik
        let idleTimer = null;
        let countdownInterval = null;
        let remainingSeconds = WARNING_SECONDS;

        function resetIdleTimer() {
            const modal = document.getElementById('idleWarningModal');
            if (modal && !modal.classList.contains('hidden')) return;

            clearTimeout(idleTimer);
            idleTimer = setTimeout(showIdleWarning, IDLE_LIMIT_MS);
        }

        function showIdleWarning() {
            remainingSeconds = WARNING_SECONDS;
            const modal = document.getElementById('idleWarningModal');
            const counterEl = document.getElementById('idleCountdown');
            if (!modal || !counterEl) return;

            counterEl.textContent = remainingSeconds;
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            clearInterval(countdownInterval);
            countdownInterval = setInterval(() => {
                remainingSeconds--;
                counterEl.textContent = Math.max(remainingSeconds, 0);
                if (remainingSeconds <= 0) {
                    clearInterval(countdownInterval);
                    performAutoLogout();
                }
            }, 1000);
        }

        window.keepSessionAlive = function () {
            clearInterval(countdownInterval);
            const modal = document.getElementById('idleWarningModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            fetch("{{ route('auth.keep-alive') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            }).finally(() => resetIdleTimer());
        };

        window.performAutoLogout = function () {
            clearInterval(countdownInterval);
            document.getElementById('logoutForm').submit();
        };

        ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evt => {
            window.addEventListener(evt, resetIdleTimer, { passive: true });
        });

        resetIdleTimer();
    })();
</script>
@else
<script>
    function openLogoutModal() {}
    function closeLogoutModal() {}
</script>
@endif
</body>
</html>