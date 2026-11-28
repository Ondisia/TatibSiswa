<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Models\ViolationCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterPagesTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $bk;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->bk = $this->makeUser('bk');
        $this->student = $this->makeStudent();
    }

    public function test_admin_master_pages_render(): void
    {
        $category = ViolationCategory::firstOrFail();

        foreach ([
            route('admin.classes.index'),
            route('admin.students.index'),
            route('admin.students.create'),
            route('admin.students.edit', $this->student->id),
            route('admin.violation-categories.index'),
            route('admin.violation-categories.create'),
            route('admin.violation-categories.edit', $category->id),
            route('admin.promotions.index'),
            route('admin.reports.index'),
        ] as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    public function test_bk_pages_render(): void
    {
        foreach ([
            route('bk.dashboard'),
            route('bk.violations.create'),
            route('bk.students.index'),
            route('bk.students.show', $this->student->id),
            route('bk.counseling.index'),
            route('bk.counseling.create'),
        ] as $url) {
            $this->actingAs($this->bk)->get($url)->assertOk();
        }
    }

    public function test_student_selectors_use_select2(): void
    {
        foreach ([
            route('bk.violations.create'),
            route('bk.counseling.create'),
            route('bk.counseling.index'),
        ] as $url) {
            $response = $this->actingAs($this->bk)->get($url);
            $response->assertOk();
            $response->assertSee('select2-student', false);
        }
    }

    public function test_admin_can_update_violation_category_level_and_points(): void
    {
        $category = ViolationCategory::where('name', 'Mencuri')->firstOrFail();

        $response = $this->actingAs($this->admin)->put(
            route('admin.violation-categories.update', $category->id),
            [
                'name' => $category->name,
                'level' => 'berat',
                'points' => 100,
                'description' => $category->description,
            ]
        );

        $response->assertRedirect(route('admin.violation-categories.index'));
        $this->assertDatabaseHas('violation_categories', [
            'id' => $category->id,
            'level' => 'berat',
            'points' => 100,
        ]);
    }
}
