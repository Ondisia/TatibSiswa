<?php

namespace Tests;

use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function makeUser(string $role, array $attributes = []): User
    {
        return User::create(array_merge([
            'nip' => 'TEST'.Str::upper(Str::random(10)),
            'name' => 'Pengguna Uji '.$role,
            'email' => Str::lower($role).'-'.Str::random(6).'@example.test',
            'phone' => '081234567890',
            'gender' => 'L',
            'position' => 'Pengguna Uji',
            'domisili' => 'Bandung',
            'avatar' => null,
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ], $attributes));
    }

    protected function makeStudent(array $attributes = []): Student
    {
        $class = SchoolClass::first();

        if (! $class) {
            $major = Major::firstOrCreate(['code' => 'RPL'], ['name' => 'Rekayasa Perangkat Lunak']);
            $class = SchoolClass::firstOrCreate(
                ['major_id' => $major->id, 'name' => 'X RPL 1']
            );
        }

        return Student::create(array_merge([
            'school_class_id' => $class->id,
            'nis' => fake()->unique()->numerify('####'),
            'name' => fake()->name(),
            'gender' => 'L',
            'total_violation_points' => 0,
            'status' => Student::STATUS_ACTIVE,
            'parent_name' => 'Orang Tua Uji',
            'parent_phone' => '081111111111',
        ], $attributes));
    }
}
