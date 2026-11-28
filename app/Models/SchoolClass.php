<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class SchoolClass extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    public const LEVELS = ['X', 'XI', 'XII'];

    protected $fillable = [
        'major_id',
        'name',
    ];

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'school_class_id');
    }

    public function activeStudents(): HasMany
    {
        return $this->students()->where('status', Student::STATUS_ACTIVE);
    }

    public function violations(): HasManyThrough
    {
        return $this->hasManyThrough(StudentViolation::class, Student::class);
    }

    /** Tingkat kelas (X / XI / XII) hasil parser nama kelas. */
    public function level(): ?string
    {
        if (preg_match('/^(XII|XI|X)\b/', trim((string) $this->name), $matches)) {
            return $matches[1];
        }

        return null;
    }

    /** Nomor rombel di akhir nama kelas (mis. "XI RPL 2" => "2"). */
    public function parallel(): string
    {
        if (preg_match('/(\d+)\s*$/', trim((string) $this->name), $matches)) {
            return $matches[1];
        }

        return '1';
    }

    public function nextLevel(): ?string
    {
        $level = $this->level();
        $index = array_search($level, self::LEVELS, true);

        return $index === false ? null : (self::LEVELS[$index + 1] ?? null);
    }
}
