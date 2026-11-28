<?php

namespace App\Support;

/**
 * Aturan sanksi berdasarkan akumulasi total poin pelanggaran siswa.
 *
 * Batas: 30 / 50 / 75 / 100 poin (sesuai tata tertib sekolah).
 */
class SanctionRule
{
    /** @var array<int, array<string, mixed>> Urut dari tertinggi ke terendah. */
    public const TIERS = [
        [
            'min_points' => 100,
            'label' => 'SP 3 / Dikeluarkan',
            'short' => 'SP 3',
            'description' => 'Surat peringatan 3 / dikembalikan ke orang tua / dikeluarkan',
            'suggestion' => 'Surat peringatan 3. Siswa dikembalikan ke orang tua dan diproses sesuai ketentuan sekolah.',
            'range' => '100+ poin',
            'tone' => 'red',
        ],
        [
            'min_points' => 75,
            'label' => 'SP 2 + Skorsing',
            'short' => 'SP 2',
            'description' => 'Surat peringatan 2 + skorsing',
            'suggestion' => 'Surat peringatan 2 dan skorsing. Pemanggilan orang tua bersama wali kelas.',
            'range' => '75 - 99 poin',
            'tone' => 'rose',
        ],
        [
            'min_points' => 50,
            'label' => 'Surat Peringatan 1',
            'short' => 'SP 1',
            'description' => 'Surat peringatan 1',
            'suggestion' => 'Surat peringatan 1 dan pembinaan lanjutan oleh Guru BK.',
            'range' => '50 - 74 poin',
            'tone' => 'orange',
        ],
        [
            'min_points' => 30,
            'label' => 'Teguran + Orang Tua',
            'short' => 'Teguran',
            'description' => 'Teguran + panggilan orang tua',
            'suggestion' => 'Teguran lisan dan pemanggilan orang tua untuk pembinaan bersama.',
            'range' => '30 - 49 poin',
            'tone' => 'amber',
        ],
        [
            'min_points' => 0,
            'label' => 'Pembinaan Awal',
            'short' => 'Normal',
            'description' => 'Belum mencapai ambang sanksi; pembinaan ringan oleh wali kelas/BK.',
            'suggestion' => 'Pembinaan ringan dan pemantauan oleh wali kelas.',
            'range' => '0 - 29 poin',
            'tone' => 'emerald',
        ],
    ];

    /** @return array<string, mixed> */
    public static function forPoints(int $points): array
    {
        foreach (self::TIERS as $tier) {
            if ($points >= $tier['min_points']) {
                return $tier;
            }
        }

        return self::TIERS[array_key_last(self::TIERS)];
    }

    public static function label(int $points): string
    {
        return self::forPoints($points)['label'];
    }

    public static function suggestion(int $points): string
    {
        return self::forPoints($points)['suggestion'];
    }

    /**
     * Kelas warna Tailwind untuk badge/status.
     */
    public static function toneClass(string $tone): string
    {
        return match ($tone) {
            'red' => 'bg-red-100 text-red-800 border-red-200',
            'rose' => 'bg-rose-100 text-rose-700 border-rose-200',
            'orange' => 'bg-orange-100 text-orange-700 border-orange-200',
            'amber' => 'bg-amber-100 text-amber-700 border-amber-200',
            default => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        };
    }
}
