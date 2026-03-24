<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = [
        'nama_aplikasi' => 'Task Reminder',
        'nama_mahasiswa' => 'Sri Lestari',
        'nim' => '23552011426',

        'fitur' => [
            'Menambahkan daftar tugas',
            'Menampilkan deadline tugas',
            'Menandai tugas selesai',
            'Monitoring tugas harian',
        ],

        'tugas' => [
            ['matkul' => 'Pemrograman Web', 'tugas' => 'Laravel Project', 'deadline' => '20-03-2026', 'status' => 'Belum'],
            ['matkul' => 'Penambangan Data', 'tugas' => 'Orange project kelompok', 'deadline' => '24-03-2026', 'status' => 'Selesai'],
            ['matkul' => 'Sistem Pakar', 'tugas' => 'Cari pengertian', 'deadline' => '25-03-2026', 'status' => 'Belum'],
        ]
    ];

    return view('landing', $data);
});