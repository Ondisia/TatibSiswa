@extends('layouts.app')

@section('title', 'Detail Bimbingan Konseling')
@section('page_title', 'Lembar Catatan Sesi Bimbingan Konseling')

@push('styles')
    {{-- Ukuran halaman cetak diubah lewat JS sebelum window.print() --}}
    <style id="counseling-print-page">@page { size: A4 portrait; margin: 14mm 16mm; }</style>
    <style>
        .print-only { display: none; }

        @media print {
            html, body {
                height: auto !important;
                min-height: 0 !important;
                background: #fff !important;
            }

            body {
                display: block !important;
                color: #111827 !important;
                font-family: 'Plus Jakarta Sans', Arial, sans-serif;
                font-size: 11pt;
                line-height: 1.5;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Sembunyikan seluruh chrome aplikasi */
            aside, header, footer, nav.fixed, .no-print, .screen-only {
                display: none !important;
            }

            main {
                display: block !important;
                width: auto !important;
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
                min-height: 0 !important;
            }

            .print-only { display: block !important; }

            .pc-head {
                text-align: center;
                border-bottom: 2px solid #111827;
                padding-bottom: 10px;
                margin-bottom: 14px;
            }

            .pc-school {
                margin: 0;
                font-size: 10pt;
                font-weight: 700;
                letter-spacing: .08em;
                text-transform: uppercase;
            }

            .pc-head h1 {
                margin: 6px 0 2px;
                font-size: 15pt;
                font-weight: 800;
                letter-spacing: .04em;
            }

            .pc-sub { margin: 0; font-size: 9pt; color: #4b5563; }

            .pc-meta {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 14px;
                font-size: 10pt;
            }

            .pc-meta th,
            .pc-meta td {
                border: 1px solid #9ca3af;
                padding: 6px 8px;
                vertical-align: top;
                text-align: left;
            }

            .pc-meta th {
                width: 18%;
                background: #f3f4f6;
                font-weight: 700;
            }

            .pc-meta td { width: 32%; }

            .pc-section {
                margin-bottom: 12px;
                break-inside: avoid;
                page-break-inside: avoid;
            }

            .pc-section h2 {
                margin: 0 0 6px;
                padding-left: 8px;
                border-left: 3px solid #111827;
                font-size: 11pt;
                font-weight: 700;
            }

            .pc-body {
                min-height: 18mm;
                padding: 8px;
                border: 1px solid #d1d5db;
                white-space: pre-wrap;
                word-break: break-word;
            }

            .pc-sign {
                width: 100%;
                border-collapse: collapse;
                margin-top: 22px;
                text-align: center;
                font-size: 10pt;
            }

            .pc-sign td {
                width: 33.33%;
                padding: 0 8px;
                vertical-align: top;
            }

            .pc-sign .pc-line {
                margin-top: 46px;
                padding-top: 5px;
                border-top: 1px solid #111827;
            }

            .pc-footer {
                margin-top: 12px;
                text-align: center;
                font-size: 8pt;
                color: #6b7280;
            }
        }
    </style>
@endpush

@section('content')
<div class="max-w-3xl space-y-6 screen-only">
    <a href="{{ route('bk.counseling.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
        &larr; Kembali ke Daftar Konseling
    </a>

    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 space-y-6">
        <!-- Header Info -->
        <div class="flex items-center justify-between pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">
                    Sesi Konseling Siswa
                </span>
                <h2 class="text-2xl font-black text-slate-800 mt-2">{{ $counseling->student->name }}</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelas: {{ $counseling->student->schoolClass->name }} • NIS: {{ $counseling->student->nis ?? '-' }}
                </p>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-400 block font-medium">Tanggal Konseling</span>
                <span class="font-bold text-slate-800 text-base mt-0.5 block">{{ $counseling->counseling_date->format('d F Y') }}</span>
                <span class="text-xs text-indigo-600 font-semibold mt-1 block">Oleh: {{ $counseling->counselor->name }}</span>
            </div>
        </div>

        <!-- 3 Pillars of Counseling -->
        <div class="space-y-4">
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">1. Pokok Permasalahan yang Dihadapi</h4>
                <p class="text-sm text-slate-800 leading-relaxed">{{ $counseling->issue_summary }}</p>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">2. Hasil Pembinaan & Kesepakatan</h4>
                <p class="text-sm text-slate-800 leading-relaxed">{{ $counseling->counseling_result }}</p>
            </div>

            <div class="p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                <h4 class="text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1.5">3. Rencana Tindak Lanjut</h4>
                <p class="text-sm text-emerald-950 font-medium leading-relaxed">{{ $counseling->follow_up_action }}</p>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <a href="{{ route('bk.students.show', $counseling->student->id) }}" class="text-xs font-bold text-indigo-600 hover:underline">
                Buka Rekam Jejak Pelanggaran Siswa Ini &rarr;
            </a>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-print-paper="a4" class="px-3.5 py-2 bg-white border border-slate-300 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-50 hover:border-indigo-300 hover:text-indigo-700 transition">
                    <i class="fa-solid fa-file fa-icon text-xs mr-1"></i>Cetak A4
                </button>
                <button type="button" data-print-paper="f4" class="px-3.5 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition shadow-sm shadow-indigo-200">
                    <i class="fa-solid fa-print fa-icon text-xs mr-1"></i>Cetak F4 / Folio
                </button>
            </div>
        </div>
        <p class="text-[11px] text-slate-400 -mt-1">
            Lembar cetak otomatis menyesuaikan kertas A4 (210 × 297 mm) atau F4/Folio (215,9 × 330 mm) dalam orientasi potret.
        </p>
    </div>
</div>

{{-- Versi cetak: dokumen A4/F4 yang bersih, tanpa chrome aplikasi --}}
<div class="print-only">
    <div class="pc-head">
        <p class="pc-school">{{ config('app.name') }}</p>
        <h1>LEMBAR CATATAN BIMBINGAN &amp; KONSELING</h1>
        <p class="pc-sub">Sesi pendampingan dan pembinaan perilaku siswa</p>
    </div>

    <table class="pc-meta">
        <tr>
            <th>Nama Siswa</th>
            <td>{{ $counseling->student->name }}</td>
            <th>Kelas</th>
            <td>{{ $counseling->student->schoolClass->name }}</td>
        </tr>
        <tr>
            <th>NIS</th>
            <td>{{ $counseling->student->nis ?? '-' }}</td>
            <th>Tanggal Sesi</th>
            <td>{{ $counseling->counseling_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <th>Guru BK</th>
            <td colspan="3">{{ $counseling->counselor->name }}</td>
        </tr>
    </table>

    <div class="pc-section">
        <h2>1. Pokok Permasalahan yang Dihadapi</h2>
        <div class="pc-body">{{ $counseling->issue_summary }}</div>
    </div>

    <div class="pc-section">
        <h2>2. Hasil Pembinaan &amp; Kesepakatan</h2>
        <div class="pc-body">{{ $counseling->counseling_result }}</div>
    </div>

    <div class="pc-section">
        <h2>3. Rencana Tindak Lanjut</h2>
        <div class="pc-body">{{ $counseling->follow_up_action }}</div>
    </div>

    <table class="pc-sign">
        <tr>
            <td>
                Siswa yang bersangkutan,
                <div class="pc-line">(tanda tangan)</div>
            </td>
            <td>
                Orang Tua / Wali,
                <div class="pc-line">(tanda tangan)</div>
            </td>
            <td>
                Guru Bimbingan &amp; Konseling,
                <div class="pc-line">{{ $counseling->counselor->name }}</div>
            </td>
        </tr>
    </table>

    <p class="pc-footer">
        Dicetak pada {{ now()->format('d F Y H:i') }} &bull; {{ config('app.name') }} &bull; Halaman 1 dari 1
    </p>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const pageStyle = document.getElementById('counseling-print-page');
        if (!pageStyle) return;

        document.querySelectorAll('[data-print-paper]').forEach(function (button) {
            button.addEventListener('click', function () {
                pageStyle.textContent = button.dataset.printPaper === 'f4'
                    ? '@page { size: 215.9mm 330mm; margin: 15mm 18mm; }'
                    : '@page { size: A4 portrait; margin: 14mm 16mm; }';

                window.print();
            });
        });
    })();
</script>
@endpush
