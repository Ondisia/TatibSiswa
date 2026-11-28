<?php

namespace App\Http\Controllers\BK;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\ViolationCategory;
use App\Support\SanctionRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ViolationController extends Controller
{
    public function create(): View
    {
        $classes = SchoolClass::with(['activeStudents' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();
        $categories = ViolationCategory::orderBy('points')->get();
        $sanctionTiers = SanctionRule::TIERS;

        return view('bk.violations.create', compact('classes', 'categories', 'sanctionTiers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_category_id' => 'required|exists:violation_categories,id',
            'violation_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'sanction' => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($validated) {
            $student = Student::active()->findOrFail($validated['student_id']);
            $category = ViolationCategory::findOrFail($validated['violation_category_id']);

            StudentViolation::create([
                'student_id' => $student->id,
                'violation_category_id' => $category->id,
                'reported_by' => Auth::id(),
                'validated_by' => Auth::id(),
                'violation_date' => $validated['violation_date'],
                'notes' => $validated['notes'] ?? null,
                'sanction' => $validated['sanction'] ?? null,
                'status' => 'validated',
                'validated_at' => now(),
            ]);

            $student->increment('total_violation_points', $category->points);

            return redirect()->route('bk.students.show', $student->id)
                ->with('success', "Pelanggaran berhasil dicatat. {$category->points} poin ditambahkan ke {$student->name}." . ($validated['sanction'] ? ' Sanksi: ' . $validated['sanction'] : ''));
        });
    }
}
