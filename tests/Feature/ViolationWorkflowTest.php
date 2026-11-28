<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViolationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $bk;
    protected User $staf;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->bk = $this->makeUser('bk');
        $this->staf = $this->makeUser('staf_bk');
        $this->student = $this->makeStudent();
    }

    public function test_bk_can_record_violation_with_sanction_and_points(): void
    {
        $category = ViolationCategory::first();
        $initialPoints = $this->student->total_violation_points;

        $response = $this->actingAs($this->bk)->post('/bk/violations', [
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'violation_date' => now()->toDateString(),
            'notes' => 'Terlambat masuk kelas.',
            'sanction' => 'Peringatan lisan dan pembinaan.',
        ]);

        $response->assertRedirect(route('bk.students.show', $this->student->id));
        $this->assertDatabaseHas('student_violations', [
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'reported_by' => $this->bk->id,
            'status' => 'validated',
            'sanction' => 'Peringatan lisan dan pembinaan.',
        ]);

        $this->student->refresh();
        $this->assertEquals($initialPoints + $category->points, $this->student->total_violation_points);
    }

    public function test_staf_bk_can_record_violation(): void
    {
        $category = ViolationCategory::first();

        $response = $this->actingAs($this->staf)->post('/bk/violations', [
            'student_id' => $this->student->id,
            'violation_category_id' => $category->id,
            'violation_date' => now()->toDateString(),
            'notes' => 'Catatan staf BK.',
            'sanction' => 'Pemanggilan orang tua.',
        ]);

        $response->assertRedirect(route('bk.students.show', $this->student->id));
        $this->assertDatabaseHas('student_violations', [
            'student_id' => $this->student->id,
            'reported_by' => $this->staf->id,
            'sanction' => 'Pemanggilan orang tua.',
        ]);
    }

    public function test_graduated_student_cannot_receive_new_violation(): void
    {
        $this->student->update(['status' => Student::STATUS_GRADUATED]);

        $response = $this->actingAs($this->bk)->post('/bk/violations', [
            'student_id' => $this->student->id,
            'violation_category_id' => ViolationCategory::first()->id,
            'violation_date' => now()->toDateString(),
        ]);

        $response->assertNotFound();
        $this->assertDatabaseCount('student_violations', 0);
    }
}
