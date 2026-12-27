<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
    ],
    'email' => ':attribute harus berupa alamat email yang valid.',
    'in' => ':attribute yang dipilih tidak valid.',
    'numeric' => ':attribute harus berupa angka.',
    'gt' => ['numeric' => ':attribute harus lebih dari :value.'],
    'unique' => ':attribute sudah dipakai.',
    'attributes' => [
        'email' => 'Email',
        'password' => 'Kata sandi',
        'nama' => 'Nama',
        'kategori' => 'Kategori',
        'kode' => 'Kode',
        'jenis' => 'Jenis',
        'bobot' => 'Bobot',
    ],
];
