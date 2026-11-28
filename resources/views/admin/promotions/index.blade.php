@extends('layouts.app')

@section('title', 'Naik Kelas')
@section('page_title', 'Pergantian Tahun Ajaran — Naik Kelas Serempak')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Proses Naik Kelas Siswa</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Centang siswa yang <strong>tetap di kelas</strong>. Siswa yang tidak dicentang akan otomatis naik ke jenjang berikutnya.
            </p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition self-start sm:self-auto">
            <i class="fa-solid fa-users fa-icon text-sm"></i>
            <span>Kelola Data Siswa</span>
        </a>
    </div>

    <!-- Aturan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total siswa aktif</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jenjang kelas</p>
            <p class="text-sm font-bold text-slate-800 mt-2">X &rarr; XI &rarr; XII</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Siswa kelas XII</p>
            <p class="text-xs text-slate-600 mt-2 leading-relaxed">Yang tidak dicentang ditandai <strong>lulus/alumni</strong>; riwayat poin tetap tersimpan.</p>
        </div>
    </div>

    <div class="bg-indigo-50/80 border border-indigo-100 rounded-2xl p-4 text-indigo-900 text-xs leading-relaxed">
        <i class="fa-solid fa-circle-info fa-icon mr-1.5"></i>
        <strong>Cara kerja:</strong> siswa yang dicentang tetap berada di kelasnya saat ini. Siswa lain dipindahkan ke kelas dengan jurusan yang sama dan nomor rombel yang sama di jenjang berikutnya. Jika kelas tujuan belum ada, sistem akan membuatnya otomatis.
    </div>

    <form method="POST" action="{{ route('admin.promotions.store') }}" id="promotion-form" class="space-y-5">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h4 class="text-sm font-bold text-slate-800">Daftar Siswa per Kelas</h4>
                <span class="text-[11px] text-slate-400">Centang = tetap di kelas</span>
            </div>

            @forelse($classes as $class)
                <div class="border-b border-slate-100 last:border-0">
                    <div class="px-5 py-3 bg-slate-50/80 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-[11px] font-black">
                                {{ $class->level() ?? '-' }}
                            </span>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ $class->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $class->major?->name ?? '-' }}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-semibold text-slate-500">{{ $class->activeStudents->count() }} siswa</span>
                    </div>

                    @forelse($class->activeStudents as $student)
                        <label class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50/70 transition cursor-pointer border-t border-slate-50 first:border-0">
                            <input
                                type="checkbox"
                                name="stay[]"
                                value="{{ $student->id }}"
                                class="stay-checkbox w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 flex-shrink-0"
                                data-next="{{ $class->level() === 'XII' ? 'Lulus' : 'Naik kelas' }}"
                            >
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $student->name }}</p>
                                <p class="text-[10px] text-slate-400">NIS {{ $student->nis ?? '-' }} &bull; Poin {{ $student->total_violation_points }}</p>
                            </div>
                            <span class="text-[10px] font-semibold px-2 py-1 rounded-lg bg-slate-100 text-slate-500 whitespace-nowrap stay-label">
                                {{ $class->level() === 'XII' ? 'Lulus' : 'Naik kelas' }}
                            </span>
                        </label>
                    @empty
                        <p class="px-5 py-4 text-xs text-slate-400">Belum ada siswa aktif di kelas ini.</p>
                    @endforelse
                </div>
            @empty
                <p class="p-8 text-center text-xs text-slate-400">Belum ada data kelas. Tambahkan master kelas terlebih dahulu.</p>
            @endforelse
        </div>

        <!-- Konfirmasi -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            @error('stay')
                <p class="text-xs text-rose-600">{{ $message }}</p>
            @enderror

            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" name="confirm" value="1" required class="mt-0.5 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 flex-shrink-0">
                <span class="text-xs text-slate-700 leading-relaxed">
                    Saya telah memeriksa daftar siswa yang tetap di kelas dan menyetujui proses kenaikan kelas ini.
                </span>
            </label>
            @error('confirm')
                <p class="text-xs text-rose-600">{{ $message }}</p>
            @enderror

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100">
                <p class="text-[11px] text-slate-400">
                    Dipilih <strong id="stay-count" class="text-indigo-600">0</strong> siswa untuk tetap di kelas.
                </p>
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition shadow-xs">
                    <i class="fa-solid fa-arrow-up-right-dots fa-icon text-sm"></i>
                    <span>Proses Naik Kelas</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('promotion-form');
        if (! form) return;

        const checkboxes = form.querySelectorAll('.stay-checkbox');
        const counter = document.getElementById('stay-count');

        function updateLabels() {
            let count = 0;
            checkboxes.forEach(function (checkbox) {
                if (! checkbox.checked) return;
                count++;
                const label = checkbox.closest('label')?.querySelector('.stay-label');
                if (label) label.textContent = 'Tetap di kelas';
            });
            checkboxes.forEach(function (checkbox) {
                if (checkbox.checked) return;
                const label = checkbox.closest('label')?.querySelector('.stay-label');
                if (label) label.textContent = checkbox.dataset.next || 'Naik kelas';
            });
            counter.textContent = count;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.addEventListener('change', updateLabels);
        });
        updateLabels();
    })();
</script>
@endpush
