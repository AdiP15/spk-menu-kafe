<?php

return [
    /*
     * Akun admin yang dibuat oleh seeder. Di server (misalnya Railway) isi lewat
     * variabel ADMIN_EMAIL, ADMIN_PASSWORD, dan ADMIN_NAME. Nilai bawaan di bawah
     * hanya untuk pengembangan lokal.
     */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin Kafe Senja'),
        'email' => env('ADMIN_EMAIL', 'admin@kafesenja.test'),
        'password' => env('ADMIN_PASSWORD', 'password'),
    ],
];
