<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nip',
        'email',
        'phone',
        'gender',
        'position',
        'domisili',
        'avatar',
        'password',
        'role',
        'is_active',
    ];

    public const ROLES = ['admin', 'bk', 'staf_bk'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function reportedViolations(): HasMany
    {
        return $this->hasMany(StudentViolation::class, 'reported_by');
    }

    public function validatedViolations(): HasMany
    {
        return $this->hasMany(StudentViolation::class, 'validated_by');
    }

    public function counselingSessions(): HasMany
    {
        return $this->hasMany(CounselingRecord::class, 'counselor_id');
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }
            if (file_exists(public_path($this->avatar))) {
                return asset($this->avatar);
            }
            if (file_exists(public_path('storage/'.$this->avatar))) {
                return asset('storage/'.$this->avatar);
            }
        }

        $roleAvatarMap = [
            'admin' => 'images/avatars/admin.jpg',
            'bk' => 'images/avatars/bk.jpg',
            'staf_bk' => 'images/avatars/guru1.jpg',
        ];

        if (isset($roleAvatarMap[$this->role]) && file_exists(public_path($roleAvatarMap[$this->role]))) {
            return asset($roleAvatarMap[$this->role]);
        }

        $name = urlencode($this->name ?? 'User');
        $bg = match ($this->role) {
            'admin' => '0f172a',
            'bk' => '4338ca',
            'staf_bk' => '0f766e',
            default => '334155',
        };

        return "https://ui-avatars.com/api/?name={$name}&background={$bg}&color=ffffff&size=128&bold=true";
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBK(): bool
    {
        return in_array($this->role, ['bk', 'staf_bk'], true);
    }

    public function isStafBK(): bool
    {
        return $this->role === 'staf_bk';
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'bk' => 'Guru BK',
            'staf_bk' => 'Staf BK',
            default => 'Pengguna',
        };
    }
}
