<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use Database\Seeders\MasterDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class StudentExcelImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_students_with_class_based_gender_and_creates_missing_classes(): void
    {
        $this->seed(MasterDataSeeder::class);

        $path = sys_get_temp_dir().'/students-import-test.xlsx';
        $spreadsheet = new Spreadsheet();

        $first = $spreadsheet->getActiveSheet();
        $first->setTitle('X TKJ 2');
        $first->fromArray($this->rows([
            ['1', '3303/024.064', '', 'Siti Aisyah'],
            ['2', '', '', 'Ahmad Fauzi'],
        ]), null, 'A1');

        $second = $spreadsheet->createSheet();
        $second->setTitle('XI TKJ 1');
        $second->fromArray($this->rows([
            ['1', '3338/025.015', '', 'Budi Santoso'],
        ]), null, 'A1');

        $third = $spreadsheet->createSheet();
        $third->setTitle('XI TKJ 2');
        $third->fromArray($this->rows([
            ['1', '', '', 'Lina Fitriani'],
        ]), null, 'A1');

        IOFactory::createWriter($spreadsheet, 'Xlsx')->save($path);

        $this->artisan('students:import-excel', ['file' => $path])->assertSuccessful();
        $this->artisan('students:import-excel', ['file' => $path])->assertSuccessful();

        $this->assertDatabaseCount('students', 4);

        $siti = Student::where('name', 'Siti Aisyah')->firstOrFail();
        $this->assertSame('P', $siti->gender);
        $this->assertSame('3303/024.064', $siti->nis);
        $this->assertSame('X TKJ 2', $siti->schoolClass->name);

        $ahmad = Student::where('name', 'Ahmad Fauzi')->firstOrFail();
        $this->assertSame('P', $ahmad->gender, 'Rombel X TKJ 2 adalah kelas putri.');
        $this->assertNull($ahmad->nis);

        $this->assertSame('L', Student::where('name', 'Budi Santoso')->firstOrFail()->gender);
        $this->assertSame('P', Student::where('name', 'Lina Fitriani')->firstOrFail()->gender);
        $this->assertNotNull(SchoolClass::where('name', 'XI TKJ 2')->first());

        unlink($path);
    }

    /**
     * @param  array<int, array<int, string>>  $data
     * @return array<int, array<int, string>>
     */
    private function rows(array $data): array
    {
        return array_merge([
            ['PRESENSI SISWA'],
            ['SMK NURUL JADID'],
            ['TAHUN PELAJARAN 2026-2027'],
            [],
            [],
            [],
            [],
            [],
            ['NO', 'NO INDUK', 'PROGRAM', 'NAMA SISWA'],
            ['', '', '', '', '1', '2'],
        ], $data);
    }
}
