@extends('layouts.app')

@section('title', 'Input Kasus Pelanggaran Langsung')
@section('page_title', 'Catat Pelanggaran & Sanksi')

@section('content')
<div class="space-y-6">
    <!-- Header Banner -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 text-sm font-bold">
                    <i class="fa-solid fa-file-pen fa-icon"></i>
                </span>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Catat Kasus Pelanggaran Langsung</h3>
            </div>
            <p class="text-xs sm:text-sm text-slate-500">
                Catat pelanggaran siswa, kronologi, dan sanksi yang diberikan.
            </p>
        </div>

        <a href="{{ route('bk.dashboard') }}" class="group inline-flex items-center gap-2 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left text-sm transition-transform group-hover:-translate-x-1"></i>
            <span>Kembali ke Analitik</span>
        </a>
    </div>

    <!-- 2-Column Responsive Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- Left: Form Input (8 Cols) -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-xs border border-slate-200/80">
                <div class="mb-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Formulir Catatan Kasus Siswa</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Isi data insiden pelanggaran siswa dengan lengkap dan objektif.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100">
                        Otoritas BK
                    </span>
                </div>

                <form method="POST" action="{{ route('bk.violations.store') }}" class="space-y-5">
                    @csrf

                    <!-- Pilih Siswa -->
                    <div>
                        <label for="student_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Pilih Siswa Pelanggar <span class="text-rose-500">*</span>
                        </label>
                        <select name="student_id" id="student_id" required class="select2-student w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition bg-white" data-placeholder="-- Ketik nama / NIS siswa --">
                            <option value=""></option>
                            @foreach($classes as $c)
                                <optgroup label="Kelas: {{ $c->name }}">
                                    @foreach($c->activeStudents as $s)
                                        <option
                                            value="{{ $s->id }}"
                                            data-points="{{ $s->total_violation_points }}"
                                            {{ old('student_id') == $s->id ? 'selected' : '' }}
                                        >
                                            {{ $s->name }} — NIS {{ $s->nis ?? '-' }} — {{ $c->name }} ({{ $s->total_violation_points }} poin)
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Ketik nama atau NIS untuk mencari siswa dengan cepat.</p>
                        @error('student_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori & Bobot Poin -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="violation_category_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Jenis Pelanggaran & Sanksi <span class="text-rose-500">*</span>
                            </label>
                            <select name="violation_category_id" id="violation_category_id" required class="select2-filter w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition bg-white" data-placeholder="-- Cari jenis pelanggaran --">
                                <option value=""></option>
                                @foreach($categories as $cat)
                                    <option
                                        value="{{ $cat->id }}"
                                        data-points="{{ $cat->points }}"
                                        data-level="{{ $cat->levelLabel() }}"
                                        {{ old('violation_category_id') == $cat->id ? 'selected' : '' }}
                                    >
                                        [{{ $cat->levelLabel() }}] {{ $cat->name }} (+{{ $cat->points }} poin)
                                    </option>
                                @endforeach
                            </select>
                            @error('violation_category_id')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="violation_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Tanggal Kejadian <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="date" 
                                name="violation_date" 
                                id="violation_date" 
                                value="{{ old('violation_date', date('Y-m-d')) }}" 
                                required 
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition bg-white"
                            >
                            @error('violation_date')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kronologi / Catatan Kejadian
                        </label>
                        <textarea 
                            name="notes" 
                            id="notes" 
                            rows="3" 
                            placeholder="Contoh: Siswa ditemukan meninggalkan kelas tanpa izin saat jam pelajaran..." 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sanction" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Sanksi / Tindak Lanjut yang Diberikan
                        </label>
                        <textarea 
                            name="sanction" 
                            id="sanction" 
                            rows="3" 
                            placeholder="Contoh: Peringatan tertulis, pemanggilan orang tua, skorsing 1 hari, pembinaan oleh BK..." 
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-sm transition"
                        >{{ old('sanction') }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1">Catat sanksi spesifik yang diberikan kepada siswa untuk kasus ini. Saran sanksi otomatis diisi berdasarkan total poin setelah pencatatan dan dapat diubah.</p>
                        <div id="sanction-preview" class="mt-2 hidden rounded-xl border border-indigo-100 bg-indigo-50/70 px-3 py-2.5 text-[11px] text-indigo-900">
                            <span id="sanction-preview-text"></span>
                        </div>
                        @error('sanction')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition shadow-xs flex items-center gap-2">
                            <i class="fa-solid fa-check fa-icon text-sm"></i>
                            <span>Simpan Pelanggaran</span>
                        </button>

                        <a href="{{ route('bk.dashboard') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold rounded-xl text-xs uppercase tracking-wider transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Guides & Reference Cards (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-indigo-50/80 border border-indigo-100 rounded-2xl p-5 text-indigo-900 shadow-xs">
                <div class="flex items-center gap-2.5 mb-2">
                    <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center font-bold text-xs shadow-2xs">
                        <i class="fa-solid fa-circle-info fa-icon"></i>
                    </span>
                    <h4 class="font-bold text-xs uppercase tracking-wide text-indigo-950">Pencatatan Langsung</h4>
                </div>
                <p class="text-xs text-indigo-800/90 leading-relaxed">
                    Catat pelanggaran, kronologi, dan <strong>sanksi</strong> yang diberikan. Poin sanksi dari kategori akan langsung diakumulasikan ke total poin siswa.
                </p>
            </div>

            <!-- Referensi Ambang Batas Poin -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-3">
                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                    <span class="text-slate-500 text-sm"><i class="fa-solid fa-chart-bar fa-icon"></i></span>
                    <h4 class="font-bold text-xs text-slate-800 uppercase tracking-wider">Tingkatan Bobot Sanksi</h4>
                </div>

                <div class="space-y-2.5 text-xs">
                    @foreach($sanctionTiers as $tier)
                        @if($tier['min_points'] > 0)
                            <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <span class="font-bold text-slate-700">{{ $tier['label'] }}</span>
                                    <span class="px-2 py-0.5 rounded font-bold text-[10px] border {{ App\Support\SanctionRule::toneClass($tier['tone']) }}">{{ $tier['range'] }}</span>
                                </div>
                                <p class="text-[11px] text-slate-500">{{ $tier['description'] }}</p>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tiers = @json($sanctionTiers);
        const studentSelect = document.getElementById('student_id');
        const categorySelect = document.getElementById('violation_category_id');
        const sanctionInput = document.getElementById('sanction');
        const preview = document.getElementById('sanction-preview');
        const previewText = document.getElementById('sanction-preview-text');

        if (! studentSelect || ! categorySelect || ! sanctionInput) return;

        let sanctionTouched = sanctionInput.value.trim().length > 0;
        sanctionInput.addEventListener('input', function () {
            sanctionTouched = sanctionInput.value.trim().length > 0;
        });

        function selectedData(select, key) {
            const option = select.options[select.selectedIndex];
            return option ? parseInt(option.dataset[key] || '0', 10) : 0;
        }

        function refreshSanctionSuggestion() {
            const current = selectedData(studentSelect, 'points');
            const added = selectedData(categorySelect, 'points');
            if (! studentSelect.value || ! categorySelect.value) {
                preview.classList.add('hidden');
                return;
            }

            const total = current + added;
            const tier = tiers.find(function (item) {
                return total >= item.min_points;
            }) || tiers[tiers.length - 1];

            previewText.innerHTML = '<strong>Total poin setelah pencatatan: ' + total + '</strong> &rarr; '
                + '<strong>' + tier.label + '</strong> — ' + tier.description;
            preview.classList.remove('hidden');

            if (! sanctionTouched) {
                sanctionInput.value = tier.suggestion;
            }
        }

        if (window.jQuery) {
            window.jQuery(studentSelect).on('change', refreshSanctionSuggestion);
            window.jQuery(categorySelect).on('change', refreshSanctionSuggestion);
        } else {
            studentSelect.addEventListener('change', refreshSanctionSuggestion);
            categorySelect.addEventListener('change', refreshSanctionSuggestion);
        }

        refreshSanctionSuggestion();
    })();
</script>
@endpush
