<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected SchoolClass $classX;
    protected SchoolClass $classXI;
    protected SchoolClass $classXII;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('role', 'admin')->firstOrFail();
        $major = Major::where('code', 'RPL')->firstOrFail();
        $this->classX = SchoolClass::where('major_id', $major->id)->where('name', 'X RPL 1')->firstOrFail();
        $this->classXI = SchoolClass::where('major_id', $major->id)->where('name', 'XI RPL 1')->firstOrFail();
        $this->classXII = SchoolClass::where('major_id', $major->id)->where('name', 'XII RPL 1')->firstOrFail();
    }

    public function test_promotion_page_requires_admin(): void
    {
        $this->actingAs($this->makeUser('bk'))->get(route('admin.promotions.index'))->assertStatus(403);
        $this->actingAs($this->admin)->get(route('admin.promotions.index'))->assertStatus(200);
    }

    public function test_unselected_students_are_promoted_and_xii_students_graduate(): void
    {
        $promoted = $this->makeStudent(['school_class_id' => $this->classX->id]);
        $stayed = $this->makeStudent(['school_class_id' => $this->classX->id]);
        $toXII = $this->makeStudent(['school_class_id' => $this->classXI->id]);
        $graduate = $this->makeStudent(['school_class_id' => $this->classXII->id]);

        $response = $this->actingAs($this->admin)->post(route('admin.promotions.store'), [
            'stay' => [$stayed->id],
            'confirm' => 1,
        ]);

        $response->assertRedirect(route('admin.promotions.index'));
        $response->assertSessionHas('success');

        $this->assertSame($this->classXI->id, $promoted->fresh()->school_class_id);
        $this->assertSame($this->classX->id, $stayed->fresh()->school_class_id);
        $this->assertSame($this->classXII->id, $toXII->fresh()->school_class_id);
        $this->assertSame(Student::STATUS_GRADUATED, $graduate->fresh()->status);
        $this->assertSame(Student::STATUS_ACTIVE, $stayed->fresh()->status);
    }

    public function test_missing_target_class_is_created_automatically(): void
    {
        $major = Major::where('code', 'DKV')->firstOrFail();
        $parallelTwo = SchoolClass::create(['major_id' => $major->id, 'name' => 'X DKV 2']);
        $student = $this->makeStudent(['school_class_id' => $parallelTwo->id]);

        $this->actingAs($this->admin)->post(route('admin.promotions.store'), [
            'confirm' => 1,
        ])->assertRedirect(route('admin.promotions.index'));

        $target = SchoolClass::where('major_id', $major->id)->where('name', 'XI DKV 2')->firstOrFail();
        $this->assertSame($target->id, $student->fresh()->school_class_id);
    }

    public function test_promotion_requires_confirmation(): void
    {
        $this->actingAs($this->admin)->post(route('admin.promotions.store'), [])
            ->assertSessionHasErrors('confirm');
    }
}
