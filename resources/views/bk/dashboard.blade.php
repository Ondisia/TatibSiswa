@extends('layouts.app')

@section('title', 'Dashboard BK')
@section('page_title', 'Dashboard BK & Staf')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Selamat datang, {{ Auth::user()->name }}.</h3>
        <p class="text-xs text-slate-500 mt-1">Catat pelanggaran, berikan sanksi, dan lakukan pemanggilan/konseling siswa dari satu tempat.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('bk.violations.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition">Catat Pelanggaran</a>
            <a href="{{ route('bk.counseling.create') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-bold transition">Catat Pemanggilan</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Pelanggaran Bulan Ini</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalViolationsThisMonth }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sesi Pemanggilan</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1">{{ $totalCounselingSessions }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Siswa Kritis (&ge;50)</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $criticalStudentsCount }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Siswa</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalStudents }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs xl:col-span-2">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Tren Pelanggaran & Pemanggilan ({{ date('Y') }})</h3>
            <div class="h-64"><canvas id="trendChart"></canvas></div>
        </div>
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200/80 shadow-xs">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Kategori Pelanggaran</h3>
            <div class="h-64"><canvas id="categoryChart"></canvas></div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Siswa Poin Tertinggi</h3>
                <a href="{{ route('bk.students.index') }}" class="text-xs text-indigo-600 font-semibold hover:underline">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($topViolators as $s)
                    <a href="{{ route('bk.students.show', $s->id) }}" class="flex items-center justify-between px-5 py-3 hover:bg-slate-50 transition">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $s->name }}</p>
                            <p class="text-[11px] text-slate-500">{{ $s->schoolClass->name ?? '-' }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $s->total_violation_points >= 50 ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">{{ $s->total_violation_points }} poin</span>
                    </a>
                @empty
                    <p class="px-5 py-6 text-sm text-slate-500">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Pelanggaran Terbaru</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentViolations as $v)
                    <div class="px-5 py-3">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-800">{{ $v->student->name ?? '-' }}</p>
                            <span class="text-[11px] text-slate-400">{{ $v->violation_date?->format('d/m/Y') }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500">{{ $v->category->name ?? '-' }} · +{{ $v->category->points ?? 0 }} poin</p>
                        @if($v->sanction)
                            <p class="text-[11px] text-indigo-700 mt-0.5">Sanksi: {{ $v->sanction }}</p>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-6 text-sm text-slate-500">Belum ada pelanggaran tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const months = @json($chartMonths);
    const trend = document.getElementById('trendChart');
    if (trend) {
        new Chart(trend, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    { label: 'Pelanggaran', data: @json($monthlyViolations), borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,0.1)', tension: 0.3, fill: true },
                    { label: 'Pemanggilan', data: @json($monthlyCounseling), borderColor: '#0f766e', backgroundColor: 'rgba(15,118,110,0.08)', tension: 0.3, fill: true }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }
    const cat = document.getElementById('categoryChart');
    if (cat) {
        new Chart(cat, {
            type: 'doughnut',
            data: { labels: @json($categoryLabels), datasets: [{ data: @json($categoryCounts), backgroundColor: ['#4f46e5','#f59e0b','#10b981','#ef4444','#8b5cf6','#06b6d4','#64748b'] }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 10 } } } } }
        });
    }
});
</script>
@endpush
