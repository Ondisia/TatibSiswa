<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\CounselingRecord;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\ViolationCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();
        $totalViolationsThisMonth = StudentViolation::whereYear('violation_date', $now->year)
            ->whereMonth('violation_date', $now->month)
            ->count();
        $totalCounselingSessions = CounselingRecord::count();
        $criticalStudentsCount = Student::active()->where('total_violation_points', '>=', 50)->count();
        $totalStudents = Student::active()->count();

        $topViolators = Student::active()->with('schoolClass')
            ->orderByDesc('total_violation_points')
            ->take(5)
            ->get();

        $chartMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyViolations = [];
        $monthlyCounseling = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthlyViolations[] = StudentViolation::whereYear('violation_date', $now->year)
                ->whereMonth('violation_date', $m)
                ->count();

            $monthlyCounseling[] = CounselingRecord::whereYear('counseling_date', $now->year)
                ->whereMonth('counseling_date', $m)
                ->count();
        }

        $categoryData = ViolationCategory::withCount('violations')
            ->orderByDesc('violations_count')
            ->get();

        $categoryLabels = $categoryData->pluck('name')->map(fn ($name) => strlen($name) > 30 ? substr($name, 0, 27) . '...' : $name)->toArray();
        $categoryCounts = $categoryData->pluck('violations_count')->toArray();

        $classData = SchoolClass::withCount('violations')
            ->orderByDesc('violations_count')
            ->take(6)
            ->get();

        $classLabels = $classData->pluck('name')->toArray();
        $classCounts = $classData->pluck('violations_count')->toArray();

        $recentViolations = StudentViolation::with(['student.schoolClass', 'category', 'reporter'])
            ->latest('violation_date')
            ->take(8)
            ->get();

        return view('bk.dashboard', compact(
            'totalViolationsThisMonth',
            'totalCounselingSessions',
            'criticalStudentsCount',
            'totalStudents',
            'topViolators',
            'chartMonths',
            'monthlyViolations',
            'monthlyCounseling',
            'categoryLabels',
            'categoryCounts',
            'classLabels',
            'classCounts',
            'recentViolations'
        ));
    }
}
