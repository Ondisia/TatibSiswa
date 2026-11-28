<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ViolationCategory extends Model
{
    use HasFactory;

    public const LEVEL_RINGAN = 'ringan';
    public const LEVEL_SEDANG = 'sedang';
    public const LEVEL_BERAT = 'berat';

    public const LEVELS = [
        self::LEVEL_RINGAN => 'Ringan',
        self::LEVEL_SEDANG => 'Sedang',
        self::LEVEL_BERAT => 'Berat',
    ];

    protected $fillable = [
        'name',
        'description',
        'points',
        'level',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
        ];
    }

    public function violations(): HasMany
    {
        return $this->hasMany(StudentViolation::class);
    }

    public function levelLabel(): string
    {
        return self::LEVELS[$this->level] ?? ucfirst((string) $this->level);
    }

    public function levelToneClass(): string
    {
        return match ($this->level) {
            self::LEVEL_BERAT => 'bg-red-100 text-red-700 border-red-200',
            self::LEVEL_SEDANG => 'bg-amber-100 text-amber-700 border-amber-200',
            default => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        };
    }
}
