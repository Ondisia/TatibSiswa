<?php

namespace App\Console\Commands;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\StudentExcelMapper;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

class ImportStudentsFromExcel extends Command
{
    protected $signature = 'students:import-excel
                            {file? : Path file Excel; default berkas absensi di root proyek}
                            {--fresh : Hapus seluruh data siswa sebelum mengimpor}';

    protected $description = 'Impor daftar siswa dari file absensi Excel ke data master siswa';

    public function handle(): int
    {
        $path = $this->resolvePath((string) $this->argument('file'));

        if (! is_file($path)) {
            $this->error("File tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        if ($this->option('fresh')) {
            Student::query()->delete();
            $this->warn('Data siswa lama dihapus.');
        }

        try {
            $spreadsheet = IOFactory::load($path);
        } catch (Throwable $exception) {
            $this->error('Gagal membaca Excel: '.$exception->getMessage());

            return self::FAILURE;
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $classesCreated = 0;
        $contradictions = [];
        $nisConflicts = [];

        $majorCodes = Major::pluck('code')->all();

        foreach ($spreadsheet->getAllSheets() as $sheet) {
            $sheetName = StudentExcelMapper::normalizeSheetName($sheet->getTitle());
            if (strcasecmp($sheetName, 'JUMLAH TOTAL') === 0) {
                continue;
            }

            $parsed = StudentExcelMapper::parseSheetName($sheetName);
            if ($parsed === null) {
                $this->warn("Sheet dilewati (nama kelas tidak dikenali): {$sheetName}");
                $skipped++;

                continue;
            }

            $major = $this->resolveMajor($parsed['code'], $majorCodes);
            if ($major === null) {
                $this->warn("Jurusan {$parsed['code']} belum ada di master; sheet dilewati: {$sheetName}");
                $skipped++;

                continue;
            }

            $className = trim("{$parsed['level']} {$major->code} {$parsed['parallel']}");
            $class = SchoolClass::firstOrCreate([
                'major_id' => $major->id,
                'name' => $className,
            ]);
            if ($class->wasRecentlyCreated) {
                $classesCreated++;
            }

            $rows = $sheet->toArray(null, true, true, false);
            [$headerIndex, $noIndex, $nisIndex, $nameIndex] = $this->findColumns($rows);

            if ($headerIndex === null || $nameIndex === null) {
                $this->warn("Sheet dilewati (header NAMA SISWA tidak ditemukan): {$sheetName}");
                $skipped++;

                continue;
            }

            $sheetCreated = 0;
            for ($i = $headerIndex + 2, $total = count($rows); $i < $total; $i++) {
                $row = $rows[$i] ?? [];
                $no = trim((string) ($row[$noIndex] ?? ''));
                $name = trim((string) ($row[$nameIndex] ?? ''));

                if (! is_numeric($no) || $name === '') {
                    continue;
                }

                $nis = StudentExcelMapper::normalizeNis(trim((string) ($row[$nisIndex] ?? '')));
                if ($nis !== null && $this->nisOwnedByOtherStudent($nis, $class->id, $name)) {
                    $nisConflicts[] = "{$sheetName}: {$name} ({$nis})";
                    $nis = null;
                }

                $gender = StudentExcelMapper::genderFor($sheetName, $name);
                $guessed = StudentExcelMapper::guessGender($name);
                if ($guessed !== null && $guessed !== $gender) {
                    $contradictions[] = "{$sheetName}: {$name} (rombel={$gender}, nama={$guessed})";
                }

                $student = Student::firstOrNew([
                    'school_class_id' => $class->id,
                    'name' => $name,
                ]);

                if (! $student->exists) {
                    $created++;
                    $sheetCreated++;
                } else {
                    $updated++;
                }

                $student->fill([
                    'nis' => $nis,
                    'gender' => $gender,
                    'status' => Student::STATUS_ACTIVE,
                ])->save();
            }

            $sheetTotal = $this->countSheetRows($rows, $headerIndex, $noIndex, $nameIndex);
            $this->line(sprintf('  %-18s %3d siswa (%d baru)', $sheetName, $sheetTotal, $sheetCreated));
        }

        $this->newLine();
        $this->info("Selesai: {$created} siswa dibuat, {$updated} diperbarui, {$skipped} sheet dilewati.");
        $this->info("Kelas baru dibuat: {$classesCreated}.");
        $this->info('Total siswa di database: '.Student::count());

        if ($contradictions !== []) {
            $this->warn('Jenis kelamin menurut rombel berbeda dengan heuristic nama (rombel yang dipakai):');
            foreach (array_slice($contradictions, 0, 30) as $item) {
                $this->line('  - '.$item);
            }
            if (count($contradictions) > 30) {
                $this->line('  ... dan '.(count($contradictions) - 30).' lainnya');
            }
        }

        if ($nisConflicts !== []) {
            $this->warn('NIS duplikat dikosongkan:');
            foreach ($nisConflicts as $item) {
                $this->line('  - '.$item);
            }
        }

        return self::SUCCESS;
    }

    private function resolvePath(string $file): string
    {
        if ($file === '') {
            return base_path('Absensi Siswa PASCA FA X-XI DAN XII TAHUN AJARAN BARU 2026-2027 (1).xls');
        }

        return str_starts_with($file, '/') ? $file : base_path($file);
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @return array{0: int|null, 1: int|null, 2: int|null, 3: int|null}
     */
    private function findColumns(array $rows): array
    {
        foreach (array_slice($rows, 0, 12) as $i => $row) {
            $noIndex = $nisIndex = $nameIndex = null;

            foreach ($row as $j => $cell) {
                $value = strtoupper(trim((string) $cell));

                if ($value === 'NAMA SISWA') {
                    $nameIndex = $j;
                } elseif ($value === 'NO INDUK') {
                    $nisIndex = $j;
                } elseif ($value === 'NO') {
                    $noIndex = $j;
                }
            }

            if ($nameIndex !== null) {
                return [$i, $noIndex, $nisIndex, $nameIndex];
            }
        }

        return [null, null, null, null];
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     */
    private function countSheetRows(array $rows, int $headerIndex, ?int $noIndex, int $nameIndex): int
    {
        $count = 0;
        for ($i = $headerIndex + 2, $total = count($rows); $i < $total; $i++) {
            $row = $rows[$i] ?? [];
            if (is_numeric(trim((string) ($row[$noIndex] ?? ''))) && trim((string) ($row[$nameIndex] ?? '')) !== '') {
                $count++;
            }
        }

        return $count;
    }

    /** @param array<int, string> $majorCodes */
    private function resolveMajor(string $code, array $majorCodes): ?Major
    {
        foreach ($majorCodes as $candidate) {
            if (strcasecmp($candidate, $code) === 0) {
                return Major::where('code', $candidate)->first();
            }
        }

        return null;
    }

    private function nisOwnedByOtherStudent(string $nis, int $classId, string $name): bool
    {
        $owner = Student::where('nis', $nis)->first();

        return $owner !== null
            && ($owner->school_class_id !== $classId || $owner->name !== $name);
    }
}
