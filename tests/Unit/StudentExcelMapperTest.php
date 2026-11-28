<?php

namespace Tests\Unit;

use App\Support\StudentExcelMapper;
use PHPUnit\Framework\TestCase;

class StudentExcelMapperTest extends TestCase
{
    public function test_parses_sheet_name_into_class_parts(): void
    {
        $this->assertSame(
            ['level' => 'XI', 'code' => 'DKV', 'parallel' => '1'],
            StudentExcelMapper::parseSheetName('XI DKV 1 PA')
        );

        $this->assertSame(
            ['level' => 'XII', 'code' => 'TKJ', 'parallel' => '1'],
            StudentExcelMapper::parseSheetName('XII TKJ')
        );

        $this->assertSame(
            ['level' => 'X', 'code' => 'APHPi', 'parallel' => '2'],
            StudentExcelMapper::parseSheetName('X   APHPi  2')
        );

        $this->assertNull(StudentExcelMapper::parseSheetName('JUMLAH TOTAL'));
    }

    public function test_gender_follows_class_roster(): void
    {
        $this->assertSame('P', StudentExcelMapper::genderFor('X TKJ 2', 'Ahmad Fauzi'));
        $this->assertSame('L', StudentExcelMapper::genderFor('XI DKV 1 PA', 'Siti Aisyah'));
        $this->assertSame('P', StudentExcelMapper::genderFor('XI DKV 2 Pi', 'Rudi Hartono'));
    }

    public function test_normalizes_nis(): void
    {
        $this->assertSame('3303/024.064', StudentExcelMapper::normalizeNis(' 3303 / 024.064 '));
        $this->assertNull(StudentExcelMapper::normalizeNis('KETERANGAN'));
        $this->assertNull(StudentExcelMapper::normalizeNis(''));
    }
}
