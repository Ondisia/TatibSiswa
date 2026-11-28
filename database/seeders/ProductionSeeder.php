<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProductionSeeder extends Seeder
{
    /**
     * Buat satu akun administrator awal dari lingkungan produksi,
     * kemudian isi master jurusan, kelas, dan kategori pelanggaran.
     */
    public function run(): void
    {
        $nip = config('services.seed.admin_nip');
        $password = config('services.seed.admin_password');

        if (! $nip || ! $password) {
            throw new RuntimeException(
                'SEED_ADMIN_NIP dan SEED_ADMIN_PASSWORD wajib diisi sebelum menjalankan ProductionSeeder.'
            );
        }

        User::firstOrCreate(
            ['nip' => $nip],
            [
                'name' => config('services.seed.admin_name', 'Administrator'),
                'email' => config('services.seed.admin_email'),
                'phone' => null,
                'gender' => 'L',
                'position' => 'Administrator Sistem',
                'domisili' => null,
                'avatar' => null,
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->call(MasterDataSeeder::class);
    }
}
