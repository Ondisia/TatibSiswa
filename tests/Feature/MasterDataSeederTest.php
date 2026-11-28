<?php

namespace Tests\Feature;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_resets_data_and_creates_only_admin_and_master_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(User::firstOrFail()->isAdmin());
        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('student_violations', 0);
        $this->assertDatabaseCount('counseling_records', 0);

        $this->assertEqualsCanonicalizing(
            ['APHPi', 'RPL', 'DKV', 'TKJ', 'TPTL', 'DPB'],
            Major::pluck('code')->all()
        );
        $this->assertDatabaseCount('school_classes', 18);
        $this->assertDatabaseCount('violation_categories', 16);
    }

    public function test_violation_points_match_school_regulations(): void
    {
        $this->seed(DatabaseSeeder::class);

        $expected = [
            'Terlambat masuk sekolah' => 5,
            'Tidak memakai atribut lengkap (topi, dasi, kaos kaki)' => 5,
            'Rambut tidak sesuai aturan' => 5,
            'Tidak mengerjakan PR / tugas' => 10,
            'Membuang sampah sembarangan' => 10,
            'Bermain HP saat pelajaran' => 15,
            'Tidak mengikuti upacara tanpa izin' => 15,
            'Menyontek saat ujian' => 20,
            'Bolos pelajaran / keluar tanpa izin' => 20,
            'Berkata kasar ke teman / guru' => 25,
            'Merokok di area sekolah' => 50,
            'Berkelahi / mem-bully teman' => 50,
            'Merusak fasilitas sekolah' => 50,
            'Membawa senjata tajam' => 75,
            'Membawa / memakai narkoba / miras' => 100,
            'Mencuri' => 100,
        ];

        foreach ($expected as $name => $points) {
            $this->assertDatabaseHas('violation_categories', [
                'name' => $name,
                'points' => $points,
            ]);
        }

        $this->assertSame(5, ViolationCategory::where('level', 'ringan')->count());
        $this->assertSame(5, ViolationCategory::where('level', 'sedang')->count());
        $this->assertSame(6, ViolationCategory::where('level', 'berat')->count());
    }

    public function test_seeder_clears_previous_demo_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->makeStudent();
        $this->makeUser('bk');

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('students', 0);
        $this->assertDatabaseCount('school_classes', 18);
        $this->assertDatabaseCount('violation_categories', 16);
        $this->assertSame(0, StudentViolation::count());
        $this->assertSame(0, SchoolClass::whereHas('students')->count());
    }
}
