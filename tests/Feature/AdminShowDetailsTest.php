<?php

namespace Tests\Feature;

use App\Models\CounselingRecord;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShowDetailsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $staf;
    protected Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $this->staf = $this->makeUser('staf_bk');
        $this->student = $this->makeStudent();
    }

    public function test_admin_can_view_student_show_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.students.show', $this->student->id));

        $response->assertStatus(200);
        $response->assertSee($this->student->name);
        $response->assertSee($this->student->nis);
        $response->assertSee('Sanksi:');
    }

    public function test_admin_can_view_user_show_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.show', $this->staf->id));

        $response->assertStatus(200);
        $response->assertSee($this->staf->name);
        $response->assertSee($this->staf->nip);
        $response->assertSee($this->staf->domisili);
        $response->assertSee($this->staf->phone);
    }

    public function test_layout_contains_live_realtime_clock_widget(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('live-clock-time');
        $response->assertSee('mobile-live-clock');
        $response->assertSee('updateAppLiveClock');
    }

    public function test_user_can_update_profile_biodata_and_domisili(): void
    {
        $response = $this->actingAs($this->staf)->put(route('profile.information.update'), [
            'name' => 'Staf BK Terupdate, S.Pd',
            'email' => 'updated.staf@sekolah.sch.id',
            'phone' => '089988776655',
            'gender' => 'L',
            'position' => 'Staf BK',
            'domisili' => 'Jl. Cisitu Lama No. 20, Coblong, Kota Bandung',
        ]);

        $response->assertSessionHas('success');
        $this->staf->refresh();
        $this->assertEquals('Staf BK Terupdate, S.Pd', $this->staf->name);
        $this->assertEquals('089988776655', $this->staf->phone);
        $this->assertEquals('Jl. Cisitu Lama No. 20, Coblong, Kota Bandung', $this->staf->domisili);
    }

    public function test_admin_reports_contains_clickable_student_and_reporter_links(): void
    {
        StudentViolation::create([
            'student_id' => $this->student->id,
            'violation_category_id' => ViolationCategory::firstOrFail()->id,
            'reported_by' => $this->staf->id,
            'validated_by' => $this->staf->id,
            'violation_date' => now()->toDateString(),
            'status' => 'validated',
            'validated_at' => now(),
        ]);
        CounselingRecord::create([
            'student_id' => $this->student->id,
            'counselor_id' => $this->staf->id,
            'counseling_date' => now()->toDateString(),
            'issue_summary' => 'Uji konseling',
            'counseling_result' => 'Selesai',
            'follow_up_action' => 'Pemantauan',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('admin/students/');
        $response->assertSee('admin/users/');
    }
}
