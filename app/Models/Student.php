<?php

namespace App\Models;

use App\Support\SanctionRule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'aktif';
    public const STATUS_GRADUATED = 'lulus';

    protected $fillable = [
        'school_class_id',
        'nis',
        'name',
        'gender',
        'total_violation_points',
        'status',
        'parent_name',
        'parent_phone',
    ];

    protected function casts(): array
    {
        return [
            'total_violation_points' => 'integer',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function violations(): HasMany
    {
        return $this->hasMany(StudentViolation::class);
    }

    public function validatedViolations(): HasMany
    {
        return $this->hasMany(StudentViolation::class)->where('status', 'validated');
    }

    public function counselingRecords(): HasMany
    {
        return $this->hasMany(CounselingRecord::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('students.status', self::STATUS_ACTIVE);
    }

    public function scopeGraduated(Builder $query): Builder
    {
        return $query->where('students.status', self::STATUS_GRADUATED);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function isGraduated(): bool
    {
        return $this->status === self::STATUS_GRADUATED;
    }

    /** @return array<string, mixed> */
    public function sanctionTier(): array
    {
        return SanctionRule::forPoints((int) $this->total_violation_points);
    }
}
