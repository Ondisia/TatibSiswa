<?php

namespace App\Support;

/**
 * Pemetaan data dari file absensi Excel ke data master siswa.
 *
 * NISN sengaja tidak dipakai: seluruh siswa tidak memilikinya di berkas sumber.
 * Jenis kelamin diambil dari rombel (sekolah memisahkan rombel putra/putri),
 * dengan fallback ke heuristik nama untuk berkas lain.
 */
class StudentExcelMapper
{
    /** @var array<int, string> */
    public const MAJOR_CODES = ['APHPi', 'RPL', 'DKV', 'TKJ', 'TPTL', 'DPB'];

    /** @var array<string, string> */
    public const GENDER_BY_SHEET = [
        'X TKJ 2' => 'P',
        'X DKV 2' => 'P',
        'X RPL 2' => 'P',
        'X DPB' => 'P',
        'X APHPi' => 'P',
        'X DKV 1' => 'L',
        'X RPL 1' => 'L',
        'X TKJ' => 'L',
        'X TPTL' => 'L',
        'XI DKV 1 PA' => 'L',
        'XI DKV 2 Pi' => 'P',
        'XI TKJ 1' => 'L',
        'XI TKJ 2' => 'P',
        'XI RPL' => 'L',
        'XI TPTL' => 'L',
        'XI DPB' => 'P',
        'XII DKV 1' => 'L',
        'XII DKV 2' => 'P',
        'XII TKJ' => 'L',
        'XII TPTL' => 'L',
        'XII RPL' => 'L',
        'XII DPB' => 'P',
    ];

    /** @var array<int, string> */
    private const FEMALE_HINTS = [
        'siti', 'nur', 'nurrita', 'nuri', 'arini', 'yasinta', 'yasmin', 'rossa',
        'fatima', 'alfiyah', 'luulus', 'raabitha', 'zulfa', 'kamila', 'shandy',
        'dea', 'zahwa', 'silvia', 'amelia', 'putri', 'rahmah', 'fadilah',
        'nikmah', 'wangi', 'anida', 'belva', 'elfara', 'melisa', 'alifah',
        'farah', 'jacinda', 'safira', 'lina', 'zahra', 'aulia', 'ivy', 'dwi',
    ];

    /** @var array<int, string> */
    private const MALE_HINTS = [
        'muhammad', 'muhamad', 'mochammad', 'moch', 'moh', 'achmad', 'ach',
        'ahmad', 'abdul', 'abdurrahman', 'ali', 'ibnu', 'fauzi', 'ridho',
        'rizki', 'rafif', 'farhan', 'dimas', 'bintang', 'aldo', 'zidan',
        'wildan', 'faizi', 'faisal', 'bima', 'naufal', 'iqbal', 'aditya',
        'andika', 'farrel', 'denie', 'ilzam', 'zainur', 'zio', 'reqgi',
        'ramadani', 'fahmi', 'habiburrahman', 'nandikha', 'ryan', 'zaghlul', 'putra',
    ];

    public static function normalizeSheetName(string $name): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $name));
    }

    /**
     * @return array{level: string, code: string, parallel: string}|null
     */
    public static function parseSheetName(string $name): ?array
    {
        $name = self::normalizeSheetName($name);

        if (! preg_match('/^(XII|XI|X)\s+([A-Za-z]+)(?:\s+(\d+))?(?:\s+(PA|Pi))?$/u', $name, $matches)) {
            return null;
        }

        $code = null;
        foreach (self::MAJOR_CODES as $candidate) {
            if (strcasecmp($candidate, $matches[2]) === 0) {
                $code = $candidate;
                break;
            }
        }

        if ($code === null) {
            return null;
        }

        return [
            'level' => strtoupper($matches[1]),
            'code' => $code,
            'parallel' => $matches[3] ?? '1',
        ];
    }

    public static function genderFor(string $sheetName, string $studentName): string
    {
        $sheetName = self::normalizeSheetName($sheetName);

        if (isset(self::GENDER_BY_SHEET[$sheetName])) {
            return self::GENDER_BY_SHEET[$sheetName];
        }

        if (str_ends_with($sheetName, ' PA')) {
            return 'L';
        }

        if (str_ends_with($sheetName, ' Pi')) {
            return 'P';
        }

        return self::guessGender($studentName) ?? 'L';
    }

    public static function guessGender(string $name): ?string
    {
        $name = ' '.strtolower((string) preg_replace('/[^a-zA-Z\s]/u', ' ', $name)).' ';

        $female = 0;
        foreach (self::FEMALE_HINTS as $hint) {
            if (str_contains($name, ' '.$hint.' ')) {
                $female++;
            }
        }

        $male = 0;
        foreach (self::MALE_HINTS as $hint) {
            if (str_contains($name, ' '.$hint.' ')) {
                $male++;
            }
        }

        if ($female === $male) {
            return null;
        }

        return $female > $male ? 'P' : 'L';
    }

    public static function normalizeNis(string $value): ?string
    {
        $value = preg_replace('/\s+/', '', $value);

        return preg_match('/^\d{3,4}\/\d{3}\.\d{3}$/', $value) ? $value : null;
    }
}
