<!DOCTYPE html>
<html lang="id" class="h-full soft-bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Masuk Sistem - {{ config('app.name') }}</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            -webkit-tap-highlight-color: transparent;
        }

        .login-panel {
            background: linear-gradient(155deg, #eef2ff 0%, #ffffff 52%, #e0f2fe 100%);
        }
    </style>
</head>
<body class="font-display text-slate-800 min-h-screen min-h-dvh flex items-center justify-center antialiased p-3.5 sm:p-6 lg:p-8 selection:bg-indigo-100 selection:text-indigo-900">

    <main class="w-full max-w-3xl">

        <div class="grid grid-cols-1 overflow-hidden rounded-2xl sm:rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5 lg:grid-cols-[0.9fr_1.1fr]">

            <!-- Panel brand (desktop) -->
            <section class="login-panel hidden lg:flex flex-col justify-between border-r border-slate-200/80 p-8 xl:p-9">
                <div>
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-200 ring-4 ring-white mb-5">
                        <i class="fa-solid fa-shield-halved fa-icon text-xl"></i>
                    </div>
                    <h2 class="text-2xl xl:text-3xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Tata tertib siswa,<br>
                        <span class="text-indigo-600">terpantau rapi.</span>
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-slate-600 max-w-xs">
                        Sistem Informasi Monitoring Tata Tertib & Bimbingan Konseling Siswa.
                    </p>
                </div>

                <ul class="space-y-3 mt-8">
                    <li class="flex items-start gap-2.5">
                        <span class="w-8 h-8 shrink-0 rounded-lg bg-white border border-indigo-100 text-indigo-600 flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-clipboard-list fa-icon text-xs"></i>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Pencatatan pelanggaran</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Dokumentasi perilaku siswa.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-8 h-8 shrink-0 rounded-lg bg-white border border-indigo-100 text-indigo-600 flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-comments fa-icon text-xs"></i>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Bimbingan konseling</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tindak lanjut dan pendampingan siswa.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-8 h-8 shrink-0 rounded-lg bg-white border border-indigo-100 text-indigo-600 flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-chart-simple fa-icon text-xs"></i>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-800">Laporan real-time</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Data siap diakses admin dan BK.</p>
                        </div>
                    </li>
                </ul>
            </section>

            <!-- Panel form -->
            <section class="px-5 py-7 sm:px-8 sm:py-8 lg:px-9 lg:py-9">

                <!-- Brand ringkas untuk mobile/tablet -->
                <div class="flex items-center gap-3 mb-6 lg:hidden">
                    <div class="w-11 h-11 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-md shadow-indigo-200">
                        <i class="fa-solid fa-shield-halved fa-icon text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight truncate">{{ config('app.name') }}</h1>
                        <p class="text-[11px] text-slate-500 truncate">Monitoring Tata Tertib & Bimbingan Konseling</p>
                    </div>
                </div>

                <div class="mb-5 sm:mb-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Masuk ke Sistem</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                            Portal Admin & BK
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
                        Gunakan Nomor Induk Pegawai (NIP) dan kata sandi Anda.
                    </p>
                </div>

                <!-- Flash Status Alert -->
                @if(session('status'))
                    <div class="mb-5 p-3 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-800 text-xs font-medium flex items-start gap-2.5">
                        <i class="fa-solid fa-circle-info fa-icon text-sm text-indigo-600 mt-0.5 shrink-0"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <!-- Error Alerts -->
                @if($errors->any())
                    <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5">
                        <i class="fa-solid fa-triangle-exclamation fa-icon text-sm text-rose-600 mt-0.5 shrink-0"></i>
                        <div class="space-y-1">
                            @foreach($errors->all() as $err)
                                <p class="font-medium">• {{ $err }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4 sm:space-y-5" novalidate>
                    @csrf

                    <!-- NIP Input -->
                    <div>
                        <label for="nip" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Nomor Induk Pegawai (NIP)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-id-card fa-icon text-sm"></i>
                            </div>
                            <input
                                type="text"
                                name="nip"
                                id="nip"
                                value="{{ old('nip') }}"
                                placeholder="Masukkan NIP Anda"
                                autocomplete="username"
                                inputmode="numeric"
                                required
                                autofocus
                                class="w-full pl-10 pr-4 py-2.5 sm:py-3 rounded-xl border border-slate-300 bg-white text-sm sm:text-base font-medium text-slate-800 shadow-2xs transition placeholder:text-slate-400 hover:border-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                            >
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock fa-icon text-sm"></i>
                            </div>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="••••••••"
                                autocomplete="current-password"
                                required
                                class="w-full pl-10 pr-12 py-2.5 sm:py-3 rounded-xl border border-slate-300 bg-white text-sm sm:text-base font-medium text-slate-800 shadow-2xs transition placeholder:text-slate-400 hover:border-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                            >

                            <!-- Satu ikon saja: class-nya diganti saat tombol ditekan -->
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                aria-controls="password"
                                title="Tampilkan kata sandi"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 sm:pr-3.5 text-slate-400 hover:text-indigo-600 focus:outline-none focus-visible:text-indigo-600 transition cursor-pointer rounded-r-xl"
                            >
                                <i id="passwordToggleIcon" class="fa-solid fa-eye fa-icon text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center pt-0.5">
                        <label class="flex items-center gap-2.5 text-xs sm:text-sm text-slate-600 hover:text-slate-900 cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 accent-indigo-600 focus:ring-indigo-500 cursor-pointer transition">
                            <span class="font-medium">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full py-3 px-4 mt-1 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 active:scale-[0.99] text-white font-bold rounded-xl transition-all shadow-lg shadow-indigo-600/20 hover:shadow-indigo-600/30 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200 text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 group"
                    >
                        <span>Masuk ke Akun</span>
                        <i class="fa-solid fa-arrow-right fa-icon text-sm transition-transform group-hover:translate-x-1"></i>
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-center text-[11px] sm:text-xs text-slate-500">
                        <i class="fa-solid fa-lock fa-icon text-[10px] mr-1 text-slate-400"></i>
                        Pendaftaran publik ditutup. Akun dikelola oleh Administrator Sekolah.
                    </p>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <p class="text-center text-[11px] sm:text-xs text-slate-500 mt-5 font-medium">
            Dikembangkan oleh
            <a href="https://ondisia.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">Ondisia</a>
            &bull;
            <a href="https://instagram.com/black_domon" target="_blank" rel="noopener noreferrer" class="font-semibold text-indigo-600 hover:text-indigo-700 hover:underline">IG: @black_domon</a>
        </p>
    </main>

    <script>
        (function () {
            const toggleButton = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('passwordToggleIcon');

            if (!toggleButton || !passwordInput || !toggleIcon) return;

            toggleButton.addEventListener('click', function () {
                const willShow = passwordInput.type === 'password';

                passwordInput.type = willShow ? 'text' : 'password';
                toggleIcon.classList.toggle('fa-eye', !willShow);
                toggleIcon.classList.toggle('fa-eye-slash', willShow);

                const label = willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi';
                toggleButton.setAttribute('aria-label', label);
                toggleButton.setAttribute('aria-pressed', String(willShow));
                toggleButton.title = label;
            });
        })();
    </script>
</body>
</html>
