<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Batas Jam Masuk
    |--------------------------------------------------------------------------
    | Siswa yang absen setelah jam ini dianggap TERLAMBAT.
    | Format: 'H:i'
    */
    'batas_masuk' => env('PRESENSI_BATAS_MASUK', '07:30'),

    /*
    |--------------------------------------------------------------------------
    | Jam Operasional
    |--------------------------------------------------------------------------
    | Di luar rentang ini tombol absen akan dinonaktifkan.
    | Format: 'H:i'
    */
    'jam_buka'  => env('PRESENSI_JAM_BUKA',  '06:00'),
    'jam_tutup' => env('PRESENSI_JAM_TUTUP', '09:00'),

    /*
    |--------------------------------------------------------------------------
    | Hari Aktif
    |--------------------------------------------------------------------------
    | 1 = Senin ... 7 = Minggu (menggunakan Carbon::dayOfWeekIso)
    */
    'hari_aktif' => [1, 2, 3, 4, 5, 6, 7], // Senin – Jumat

];