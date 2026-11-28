<?php

namespace Database\Seeders;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\ViolationCategory;
use Illuminate\Database\Seeder;

/**
 * Master data bersama untuk lingkungan lokal maupun produksi:
 * - 6 jurusan (API) dan jenjang kelas X, XI, XII tiap jurusan;
 * - 16 kategori pelanggaran lengkap dengan kategori dan bobot poin.
 */
class MasterDataSeeder extends Seeder
{
    /** @var array<int, array{code: string, name: string}> */
    public const MAJORS = [
        ['code' => 'APHPi', 'name' => 'Agribisnis Pengolahan Hasil Perikanan'],
        ['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak'],
        ['code' => 'DKV', 'name' => 'Desain Komunikasi Visual'],
        ['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan'],
        ['code' => 'TPTL', 'name' => 'Teknik Pembangkit Tenaga Listrik'],
        ['code' => 'DPB', 'name' => 'Desain Produksi Busana'],
    ];

    /** @var array<int, string> */
    public const LEVELS = ['X', 'XI', 'XII'];

    /** @var array<int, array{name: string, level: string, points: int, description: string}> */
    public const VIOLATIONS = [
        [
            'name' => 'Terlambat masuk sekolah',
            'level' => ViolationCategory::LEVEL_RINGAN,
            'points' => 5,
            'description' => 'Datang terlambat ke sekolah atau ke kelas tanpa alasan yang sah.',
        ],
        [
            'name' => 'Tidak memakai atribut lengkap (topi, dasi, kaos kaki)',
            'level' => ViolationCategory::LEVEL_RINGAN,
            'points' => 5,
            'description' => 'Atribut seragam tidak lengkap atau tidak sesuai ketentuan sekolah.',
        ],
        [
            'name' => 'Rambut tidak sesuai aturan',
            'level' => ViolationCategory::LEVEL_RINGAN,
            'points' => 5,
            'description' => 'Model atau warna rambut tidak sesuai dengan tata tertib sekolah.',
        ],
        [
            'name' => 'Tidak mengerjakan PR / tugas',
            'level' => ViolationCategory::LEVEL_RINGAN,
            'points' => 10,
            'description' => 'Tidak mengumpulkan pekerjaan rumah atau tugas yang diberikan guru.',
        ],
        [
            'name' => 'Membuang sampah sembarangan',
            'level' => ViolationCategory::LEVEL_RINGAN,
            'points' => 10,
            'description' => 'Membuang sampah tidak pada tempat yang telah disediakan.',
        ],
        [
            'name' => 'Bermain HP saat pelajaran',
            'level' => ViolationCategory::LEVEL_SEDANG,
            'points' => 15,
            'description' => 'Menggunakan telepon genggam untuk hal di luar kegiatan pembelajaran.',
        ],
        [
            'name' => 'Tidak mengikuti upacara tanpa izin',
            'level' => ViolationCategory::LEVEL_SEDANG,
            'points' => 15,
            'description' => 'Tidak mengikuti upacara bendera tanpa izin dari pihak sekolah.',
        ],
        [
            'name' => 'Menyontek saat ujian',
            'level' => ViolationCategory::LEVEL_SEDANG,
            'points' => 20,
            'description' => 'Mencontek atau membawa alat bantu belajar yang tidak diizinkan saat ujian.',
        ],
        [
            'name' => 'Bolos pelajaran / keluar tanpa izin',
            'level' => ViolationCategory::LEVEL_SEDANG,
            'points' => 20,
            'description' => 'Tidak hadir di kelas atau meninggalkan area sekolah tanpa izin.',
        ],
        [
            'name' => 'Berkata kasar ke teman / guru',
            'level' => ViolationCategory::LEVEL_SEDANG,
            'points' => 25,
            'description' => 'Menggunakan kata-kata kasar, menghina, atau berteriak kepada teman maupun guru.',
        ],
        [
            'name' => 'Merokok di area sekolah',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 50,
            'description' => 'Merokok atau menggunakan vape di lingkungan area sekolah.',
        ],
        [
            'name' => 'Berkelahi / mem-bully teman',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 50,
            'description' => 'Terlibat perkelahian atau melakukan perundungan terhadap teman.',
        ],
        [
            'name' => 'Merusak fasilitas sekolah',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 50,
            'description' => 'Merusak sarana, prasarana, atau properti milik sekolah.',
        ],
        [
            'name' => 'Membawa senjata tajam',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 75,
            'description' => 'Membawa atau menyimpan senjata tajam di lingkungan sekolah.',
        ],
        [
            'name' => 'Membawa / memakai narkoba / miras',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 100,
            'description' => 'Membawa, menggunakan, atau mengedarkan narkoba maupun minuman keras.',
        ],
        [
            'name' => 'Mencuri',
            'level' => ViolationCategory::LEVEL_BERAT,
            'points' => 100,
            'description' => 'Mengambil barang milik orang lain tanpa izin dan tanpa hak.',
        ],
    ];

    public function run(): void
    {
        foreach (self::MAJORS as $major) {
            $record = Major::firstOrCreate(
                ['code' => $major['code']],
                ['name' => $major['name']]
            );

            foreach (self::LEVELS as $level) {
                SchoolClass::firstOrCreate([
                    'major_id' => $record->id,
                    'name' => trim("{$level} {$record->code} 1"),
                ]);
            }
        }

        foreach (self::VIOLATIONS as $violation) {
            ViolationCategory::firstOrCreate(
                ['name' => $violation['name']],
                $violation
            );
        }
    }
}
