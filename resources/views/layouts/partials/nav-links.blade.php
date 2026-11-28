{{-- ======================================================== --}}
{{-- 1. ROLE: ADMIN                                          --}}
{{-- ======================================================== --}}
@if(Auth::user()->isAdmin())
    <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
        Administrator
    </div>

    <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-chart-column fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-users-gear fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Manajemen Pengguna</span>
    </a>

    <div class="pt-2 pb-1">
        <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
            Master Data
        </div>
        <a href="{{ route('admin.classes.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.classes.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
            <i class="fa-solid fa-school fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.classes.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
            <span>Kelas & Jurusan</span>
        </a>
        <a href="{{ route('admin.students.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.students.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
            <i class="fa-solid fa-user-graduate fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.students.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
            <span>Data Siswa</span>
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.promotions.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
            <i class="fa-solid fa-arrow-up-right-dots fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.promotions.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
            <span>Naik Kelas</span>
        </a>
        <a href="{{ route('admin.violation-categories.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.violation-categories.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
            <i class="fa-solid fa-triangle-exclamation fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.violation-categories.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
            <span>Kategori Pelanggaran</span>
        </a>
    </div>

    <a href="{{ route('admin.reports.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-file-lines fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('admin.reports.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Laporan</span>
    </a>
@endif

{{-- ======================================================== --}}
{{-- 2. ROLE: BK & STAF BK                                   --}}
{{-- ======================================================== --}}
@if(Auth::user()->isBK())
    <div class="px-2 py-1 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
        {{ Auth::user()->isStafBK() ? 'Staf BK' : 'Guru BK' }}
    </div>

    <a href="{{ route('bk.dashboard') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('bk.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-chart-simple fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('bk.dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('bk.violations.create') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('bk.violations.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-square-pen fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('bk.violations.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Catat Pelanggaran</span>
    </a>

    <a href="{{ route('bk.students.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('bk.students.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-address-card fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('bk.students.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Data Siswa & Rekam Jejak</span>
    </a>

    <a href="{{ route('bk.counseling.index') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('bk.counseling.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-comment-dots fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('bk.counseling.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Pemanggilan / Konseling</span>
    </a>
@endif

<div class="pt-3 border-t border-slate-200">
    <a href="{{ route('profile.edit') }}" class="group flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium transition-colors {{ request()->routeIs('profile.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-indigo-700 hover:bg-slate-100' }}">
        <i class="fa-solid fa-user-gear fa-fw fa-icon fa-icon-rotate text-sm {{ request()->routeIs('profile.*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}"></i>
        <span>Profil & Kata Sandi</span>
    </a>
</div>
