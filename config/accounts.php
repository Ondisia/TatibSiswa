<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kata Sandi Awal Akun Buatan Admin
    |--------------------------------------------------------------------------
    |
    | Dipakai saat admin membuat pengguna baru atau mereset kata sandi.
    | Nilai ini bisa diganti lewat DEFAULT_USER_PASSWORD di file .env.
    |
    */

    'default_password' => env('DEFAULT_USER_PASSWORD') ?: 'password123',

];
