<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Reset seluruh data aplikasi, lalu buat ulang:
     * - satu akun administrator;
     * - master jurusan (APHPi, RPL, DKV, TKJ, TPTL, DPB) dan kelas X/XI/XII;
     * - 16 kategori pelanggaran sesuai tata tertib sekolah.
     *
     * Tidak ada akun BK, siswa, pelanggaran, maupun konseling contoh.
     */
    public function run(): void
    {
        $this->resetData();

        User::create([
            'nip' => config('services.seed.admin_nip') ?: 'ADMIN001',
            'name' => config('services.seed.admin_name', 'Administrator Utama'),
            'email' => config('services.seed.admin_email') ?: 'admin@sekolah.sch.id',
            'phone' => null,
            'gender' => 'L',
            'position' => 'Administrator Sistem',
            'domisili' => null,
            'avatar' => null,
            'password' => Hash::make(config('services.seed.admin_password') ?: 'password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->call(MasterDataSeeder::class);
    }

    private function resetData(): void
    {
        foreach ([
            'sessions',
            'counseling_records',
            'student_violations',
            'students',
            'violation_categories',
            'school_classes',
            'majors',
            'users',
        ] as $table) {
            DB::table($table)->delete();
        }
    }
}
