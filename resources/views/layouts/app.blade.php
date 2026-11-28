<!DOCTYPE html>
<html lang="id" class="h-full soft-bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        body { 
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; 
            -webkit-tap-highlight-color: transparent; 
        }

        /* Smooth Drawer — pakai transform eksplisit agar tidak bentrok dengan
           properti `translate` milik Tailwind v4. */
        #mobile-drawer {
            transform: translateX(-100%);
            transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        #mobile-drawer.open {
            transform: translateX(0) !important;
        }
        #mobile-backdrop {
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }
        #mobile-backdrop.open {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen min-h-dvh flex flex-col md:flex-row overflow-x-hidden selection:bg-indigo-100 selection:text-indigo-900">

    <!-- ======================================================== -->
    <!-- 1. MOBILE TOP APP BAR (Sticky on Android & iOS)          -->
    <!-- ======================================================== -->
    <header class="md:hidden sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/90 px-4 py-2.5 flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-2.5">
            <!-- Hamburger Button -->
            <button 
                type="button" 
                id="hamburger-btn" 
                data-drawer-open
                aria-label="Buka Menu"
                class="w-9 h-9 rounded-lg flex items-center justify-center text-slate-600 bg-slate-100 hover:bg-slate-200 active:scale-95 transition focus:outline-none"
            >
                <i class="fa-solid fa-bars fa-icon text-base"></i>
            </button>

            <div>
                <h1 class="text-sm font-bold tracking-tight text-slate-900 leading-tight">{{ config('app.name') }}</h1>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span id="mobile-live-clock" class="text-[10px] font-mono font-bold text-indigo-600">--:--:-- WIB</span>
                </div>
            </div>
        </div>

        <!-- Mobile User Profile Pill (Photo, Name & Role) -->
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 py-1 pl-2 pr-1 rounded-xl hover:bg-slate-100 active:scale-95 transition max-w-[48vw] min-w-0 group" title="Buka Profil Pengguna">
            <div class="text-right min-w-0">
                <p class="text-xs font-bold text-slate-800 truncate leading-tight group-hover:text-indigo-600 transition">{{ Auth::user()->name }}</p>
                <div class="flex items-center justify-end gap-1.5 mt-0.5">
                    <span class="inline-block text-[9px] font-bold uppercase px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 border border-slate-200 leading-none whitespace-nowrap">
                        {{ Auth::user()->roleLabel() }}
                    </span>
                </div>
            </div>
            <img 
                src="{{ Auth::user()->avatar_url }}" 
                alt="{{ Auth::user()->name }}" 
                class="w-8 h-8 rounded-full object-cover ring-2 ring-slate-200 shadow-xs flex-shrink-0 group-hover:ring-indigo-500 transition"
                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=ffffff&size=128&bold=true'"
            >
        </a>
    </header>

    <!-- ======================================================== -->
    <!-- 2. MOBILE DRAWER OVERLAY & SIDE PANEL                     -->
    <!-- ======================================================== -->
    <div 
        id="mobile-backdrop" 
        class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 md:hidden opacity-0 invisible pointer-events-none transition-all"
    ></div>

    <div 
        id="mobile-drawer" 
        class="fixed inset-y-0 left-0 z-50 w-72 max-w-[82vw] bg-white text-slate-700 flex flex-col shadow-2xl md:hidden border-r border-slate-200"
    >
        <!-- Drawer Header -->
        <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200">
                    <i class="fa-solid fa-shield-halved fa-icon text-sm"></i>
                </span>
                <div class="min-w-0">
                    <span class="text-sm font-bold tracking-tight text-slate-900 block truncate">{{ config('app.name') }}</span>
                    <span class="text-[10px] text-slate-500 block truncate">Sistem Bimbingan Konseling</span>
                </div>
            </div>
            <button 
                type="button" 
                id="drawer-close-btn" 
                aria-label="Tutup menu"
                class="w-8 h-8 shrink-0 rounded-lg text-slate-500 hover:text-slate-800 bg-white border border-slate-200 hover:bg-slate-100 flex items-center justify-center transition"
            >
                <i class="fa-solid fa-xmark fa-icon text-sm"></i>
            </button>
        </div>

        <!-- User Info Drawer -->
        <a href="{{ route('profile.edit') }}" class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/60 hover:bg-indigo-50/70 flex items-center gap-3 transition group">
            <img 
                src="{{ Auth::user()->avatar_url }}" 
                alt="{{ Auth::user()->name }}" 
                class="w-10 h-10 rounded-full object-cover ring-2 ring-slate-200 flex-shrink-0 group-hover:ring-indigo-400 transition shadow-xs"
                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=ffffff&size=128&bold=true'"
            >
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-slate-900 truncate group-hover:text-indigo-600 transition">{{ Auth::user()->name }}</p>
                <div class="flex items-center gap-2 mt-0.5 text-[11px] text-slate-500">
                    <span class="font-mono text-[10px]">#{{ Auth::user()->nip }}</span>
                    <span>•</span>
                    <span class="uppercase font-bold text-[9px] px-1.5 py-0.2 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 whitespace-nowrap">
                        {{ Auth::user()->roleLabel() }}
                    </span>
                </div>
            </div>
        </a>

        <!-- Drawer Navigation Items -->
        <nav class="flex-1 px-3 py-3 space-y-1 text-xs overflow-y-auto">
            @include('layouts.partials.nav-links')
        </nav>

        <!-- Drawer Logout -->
        <div class="p-3 border-t border-slate-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-slate-600 hover:text-rose-600 hover:bg-rose-50 text-xs font-medium transition group">
                    <i class="fa-solid fa-right-from-bracket fa-icon text-sm text-slate-400 group-hover:text-rose-500"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. DESKTOP STATIC SIDEBAR (Visible on Windows / PC)       -->
    <!-- ======================================================== -->
    <aside class="hidden md:flex w-64 bg-white text-slate-700 flex-col flex-shrink-0 min-h-screen min-h-dvh border-r border-slate-200 shadow-sm shadow-slate-900/5">
        <!-- Brand Header -->
        <div class="px-5 py-4 border-b border-slate-200 flex items-center gap-2.5">
            <span class="w-9 h-9 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-200">
                <i class="fa-solid fa-shield-halved fa-icon text-sm"></i>
            </span>
            <div class="min-w-0">
                <h1 class="text-sm font-bold tracking-tight text-slate-900 block truncate">{{ config('app.name') }}</h1>
                <p class="text-[10px] text-slate-500 block truncate">Sistem Bimbingan & Konseling</p>
            </div>
        </div>

        <!-- User Profile Card -->
        <a href="{{ route('profile.edit') }}" class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/60 flex items-center gap-3 hover:bg-indigo-50/70 transition group" title="Buka Profil Pengguna">
            <img 
                src="{{ Auth::user()->avatar_url }}" 
                alt="{{ Auth::user()->name }}" 
                class="w-10 h-10 rounded-full object-cover ring-2 ring-slate-200 flex-shrink-0 group-hover:ring-indigo-400 transition shadow-xs"
                onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=ffffff&size=128&bold=true'"
            >
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-slate-900 truncate group-hover:text-indigo-600 transition">{{ Auth::user()->name }}</p>
                <div class="flex items-center gap-2 mt-0.5 min-w-0">
                    <span class="text-[10px] text-slate-500 font-mono truncate">#{{ Auth::user()->nip }}</span>
                    <span class="text-[9px] font-bold uppercase px-1.5 py-0.2 rounded bg-indigo-50 text-indigo-700 border border-indigo-100 whitespace-nowrap">
                        {{ Auth::user()->roleLabel() }}
                    </span>
                </div>
            </div>
        </a>

        <!-- Desktop Navigation Items -->
        <nav class="flex-1 px-3 py-3 space-y-1 text-xs overflow-y-auto">
            @include('layouts.partials.nav-links')
        </nav>

        <!-- Logout Action -->
        <div class="p-3 border-t border-slate-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-600 hover:bg-rose-50 hover:text-rose-600 transition text-xs font-medium group">
                    <i class="fa-solid fa-right-from-bracket fa-icon text-sm text-slate-400 group-hover:text-rose-500"></i>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 4. MAIN CONTENT AREA                                     -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 w-full min-h-screen">
        <!-- Desktop Header Bar -->
        <header class="hidden md:flex bg-white border-b border-slate-200 px-8 py-3 items-center justify-between sticky top-0 z-20 shadow-xs">
            <div>
                <h2 class="text-base font-bold text-slate-900 leading-tight">@yield('page_title', 'Aplikasi Monitoring BK')</h2>
                <p class="text-xs text-slate-500">Khusus Pencatatan Perilaku & Bimbingan Konseling Siswa</p>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Live Realtime Clock Widget -->
                <div class="hidden lg:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 shadow-2xs">
                    <div class="w-7 h-7 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0">
                        <i class="fa-regular fa-clock fa-icon fa-icon-rotate text-xs animate-pulse"></i>
                    </div>
                    <div class="leading-tight">
                        <div class="flex items-center gap-1.5">
                            <span id="live-clock-time" class="font-mono font-extrabold text-slate-800 text-xs tracking-tight">--:--:-- WIB</span>
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                        </div>
                        <p id="live-clock-date" class="text-[10px] text-slate-500 font-medium">Memuat tanggal...</p>
                    </div>
                </div>

                <div class="hidden xl:flex items-center gap-2 text-xs text-slate-500 font-medium px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Tahun Ajaran Aktif</span>
                </div>

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-2 py-1 pr-1 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition group" title="Pengaturan Profil">
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 transition">{{ Auth::user()->name }}</p>
                        <div class="flex items-center justify-end gap-1.5 mt-0.5">
                            <span class="text-[10px] text-slate-400 font-mono">NIP: {{ Auth::user()->nip }}</span>
                            <span class="text-[9px] font-bold uppercase px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                {{ Auth::user()->roleLabel() }}
                            </span>
                        </div>
                    </div>
                    <img 
                        src="{{ Auth::user()->avatar_url }}" 
                        alt="{{ Auth::user()->name }}" 
                        class="w-9 h-9 rounded-full object-cover ring-2 ring-slate-200 group-hover:ring-indigo-500 transition shadow-xs flex-shrink-0"
                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4f46e5&color=ffffff&size=128&bold=true'"
                    >
                </a>
            </div>
        </header>

        <!-- Flash Messages & Main Body Content -->
        <main class="flex-1 p-3.5 sm:p-5 md:p-8 pb-24 md:pb-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 flex items-start gap-3 text-xs sm:text-sm">
                    <i class="fa-solid fa-circle-check fa-icon text-base text-emerald-600 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold text-emerald-900">Berhasil</p>
                        <p class="text-emerald-700 mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 flex items-start gap-3 text-xs sm:text-sm">
                    <i class="fa-solid fa-circle-xmark fa-icon text-base text-rose-600 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold text-rose-900">Perhatian</p>
                        <p class="text-rose-700 mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-3.5 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-900 flex items-start gap-3 text-xs sm:text-sm">
                    <i class="fa-solid fa-circle-info fa-icon text-base text-indigo-600 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold text-indigo-900">Informasi</p>
                        <p class="text-indigo-700 mt-0.5">{{ session('info') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Desktop Footer -->
        <footer class="hidden md:block bg-white border-t border-slate-200 px-8 py-3 text-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }} &bull; Sistem Monitoring Tata Tertib & Bimbingan Konseling Siswa.</p>
            <p class="mt-1">
                Dikembangkan oleh
                <a href="https://ondisia.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:underline"><i class="fa-solid fa-globe fa-icon text-[10px] mr-0.5"></i>Ondisia</a>
                &bull;
                <a href="https://instagram.com/black_domon" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:underline"><i class="fa-brands fa-instagram fa-icon text-[10px] mr-0.5"></i>IG: @black_domon</a>
            </p>
        </footer>

        <!-- Mobile Footer -->
        <footer class="md:hidden bg-white border-t border-slate-200 px-4 py-2 text-center text-[10px] text-slate-500 mb-14">
            &copy; {{ date('Y') }} {{ config('app.name') }} &bull; Dikembangkan oleh
            <a href="https://ondisia.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600"><i class="fa-solid fa-globe fa-icon text-[9px] mr-0.5"></i>Ondisia</a>
            &bull;
            <a href="https://instagram.com/black_domon" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600"><i class="fa-brands fa-instagram fa-icon text-[9px] mr-0.5"></i>IG: @black_domon</a>
        </footer>
    </div>

    <!-- ======================================================== -->
    <!-- 5. MOBILE BOTTOM NAVIGATION BAR (Thumb-friendly on Android)-->
    <!-- ======================================================== -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200 px-3 py-1.5 flex items-center justify-around shadow-lg">
        @if(Auth::user()->isBK())
            <a href="{{ route('bk.dashboard') }}" class="flex flex-col items-center py-1 px-2.5 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('bk.dashboard') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-chart-simple fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('bk.violations.create') }}" class="flex flex-col items-center py-1 px-2.5 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('bk.violations.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-square-pen fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Catat</span>
            </a>
            <a href="{{ route('bk.students.index') }}" class="flex flex-col items-center py-1 px-2.5 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('bk.students.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-user-graduate fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Siswa</span>
            </a>
            <a href="{{ route('bk.counseling.index') }}" class="flex flex-col items-center py-1 px-2.5 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('bk.counseling.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-comment-dots fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Panggil</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center py-1 px-2.5 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('profile.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-user-gear fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Profil</span>
            </a>
        @endif

        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center py-1 px-2 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-chart-column fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center py-1 px-2 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-users-gear fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Pengguna</span>
            </a>

            <a href="{{ route('admin.students.index') }}" class="flex flex-col items-center py-1 px-2 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('admin.students.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-graduation-cap fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Siswa</span>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex flex-col items-center py-1 px-2 rounded-lg text-[10px] font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'text-indigo-600' : 'text-slate-500' }}">
                <i class="fa-solid fa-file-lines fa-icon fa-icon-rotate text-base mb-0.5"></i>
                <span>Laporan</span>
            </a>

            <!-- Menu lengkap (Kelas, Naik Kelas, Kategori, Profil) lewat drawer -->
            <button type="button" data-drawer-open aria-label="Buka menu lainnya" class="flex flex-col items-center py-1 px-2 rounded-lg text-[10px] font-semibold text-slate-500 active:scale-95 transition">
                <i class="fa-solid fa-bars fa-icon text-base mb-0.5"></i>
                <span>Lainnya</span>
            </button>
        @endif
    </nav>



    <!-- Drawer JavaScript Logic -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const openButtons = document.querySelectorAll('[data-drawer-open]');
            const closeBtn = document.getElementById('drawer-close-btn');
            const drawer = document.getElementById('mobile-drawer');
            const backdrop = document.getElementById('mobile-backdrop');

            function openDrawer() {
                if (!drawer || !backdrop) return;
                drawer.classList.add('open');
                backdrop.classList.add('open');
                document.body.classList.add('overflow-hidden');
                openButtons.forEach(function (button) { button.setAttribute('aria-expanded', 'true'); });
            }

            function closeDrawer() {
                if (!drawer || !backdrop) return;
                drawer.classList.remove('open');
                backdrop.classList.remove('open');
                document.body.classList.remove('overflow-hidden');
                openButtons.forEach(function (button) { button.setAttribute('aria-expanded', 'false'); });
            }

            openButtons.forEach(function (button) {
                button.addEventListener('click', openDrawer);
            });
            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            if (backdrop) backdrop.addEventListener('click', closeDrawer);
            
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeDrawer();
            });

            // Close when clicking nav items
            document.querySelectorAll('#mobile-drawer a').forEach(function(link) {
                link.addEventListener('click', closeDrawer);
            });

            // Live Realtime Digital Clock Widget
            function updateAppLiveClock() {
                const now = new Date();
                const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

                const day = dayNames[now.getDay()];
                const date = String(now.getDate()).padStart(2, '0');
                const month = monthNames[now.getMonth()];
                const year = now.getFullYear();

                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');

                const timeFormatted = `${hours}:${minutes}:${seconds} WIB`;
                const dateFormatted = `${day}, ${date} ${month} ${year}`;

                const elDesktopTime = document.getElementById('live-clock-time');
                const elDesktopDate = document.getElementById('live-clock-date');
                const elMobileTime = document.getElementById('mobile-live-clock');

                if (elDesktopTime) elDesktopTime.textContent = timeFormatted;
                if (elDesktopDate) elDesktopDate.textContent = dateFormatted;
                if (elMobileTime) elMobileTime.textContent = timeFormatted;
            }

            updateAppLiveClock();
            setInterval(updateAppLiveClock, 1000);
        });
    </script>

    @stack('scripts')
</body>
</html>
