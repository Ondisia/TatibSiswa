<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PromotionController extends Controller
{
    /**
     * Halaman kenaikan kelas: admin memilih siswa yang TETAP di kelas.
     * Siswa lain otomatis naik ke jenjang berikutnya (X -> XI -> XII),
     * sedangkan siswa XII yang tidak dipilih ditandai lulus/alumni.
     */
    public function index(): View
    {
        $classes = SchoolClass::with([
            'major',
            'activeStudents' => fn ($query) => $query->orderBy('name'),
        ])->get()->sortBy(function (SchoolClass $class) {
            $levelIndex = array_search($class->level(), SchoolClass::LEVELS, true);

            return [
                $levelIndex === false ? 99 : $levelIndex,
                (string) $class->major?->code,
                $class->parallel(),
            ];
        })->values();

        $summary = [
            'total' => Student::active()->count(),
        ];

        return view('admin.promotions.index', compact('classes', 'summary'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'stay' => 'nullable|array',
            'stay.*' => 'integer|exists:students,id',
            'confirm' => 'accepted',
        ]);

        $stayIds = array_map('intval', $validated['stay'] ?? []);
        $stats = ['promoted' => 0, 'stayed' => 0, 'graduated' => 0, 'created_classes' => 0];

        DB::transaction(function () use ($stayIds, &$stats) {
            $classes = SchoolClass::with('major')->get();

            foreach (Student::active()->with('schoolClass.major')->get() as $student) {
                if (in_array($student->id, $stayIds, true)) {
                    $stats['stayed']++;

                    continue;
                }

                $current = $student->schoolClass;
                if (! $current) {
                    continue;
                }

                if ($current->level() === 'XII') {
                    $student->update(['status' => Student::STATUS_GRADUATED]);
                    $stats['graduated']++;

                    continue;
                }

                $nextLevel = $current->nextLevel();
                if (! $nextLevel) {
                    continue;
                }

                $target = $this->resolveTargetClass($classes, $current, $nextLevel, $stats);
                if (! $target) {
                    continue;
                }

                $student->update(['school_class_id' => $target->id]);
                $stats['promoted']++;
            }
        });

        return redirect()->route('admin.promotions.index')->with(
            'success',
            sprintf(
                'Proses naik kelas selesai: %d siswa naik kelas, %d tetap di kelas, %d siswa kelas XII ditandai lulus, %d kelas baru dibuat.',
                $stats['promoted'],
                $stats['stayed'],
                $stats['graduated'],
                $stats['created_classes']
            )
        );
    }

    /**
     * Cari kelas tujuan: jurusan sama, jenjang berikutnya, nomor rombel sama.
     * Bila belum tersedia, kelas tujuan dibuat otomatis.
     *
     * @param  \Illuminate\Support\Collection<int, SchoolClass>  $classes
     * @param  array<string, int>  $stats
     */
    private function resolveTargetClass($classes, SchoolClass $current, string $nextLevel, array &$stats): ?SchoolClass
    {
        $sameMajor = $classes->filter(fn (SchoolClass $class) => $class->major_id === $current->major_id);

        $target = $sameMajor->first(
            fn (SchoolClass $class) => $class->level() === $nextLevel && $class->parallel() === $current->parallel()
        );

        if ($target) {
            return $target;
        }

        // Jika rombel tujuan belum tersedia, buat kelas baru dengan nomor rombel yang sama.
        $major = $current->major ?? Major::find($current->major_id);
        if (! $major) {
            return null;
        }

        $target = SchoolClass::create([
            'major_id' => $major->id,
            'name' => trim("{$nextLevel} {$major->code} {$current->parallel()}"),
        ]);
        $classes->push($target);
        $stats['created_classes']++;

        return $target;
    }
}
