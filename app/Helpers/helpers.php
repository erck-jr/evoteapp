<?php

use App\Models\Siswa;
use App\Models\DataSekolah;

if (!function_exists('getDataSekolah')) {
    /**
     * Helper untuk mendapatkan nilai setting berdasarkan key
     *
     * @param string $key
     * @return string|null
     */
    function getDataSekolah($key)
    {
        return DataSekolah::getDataSekolah($key);
    }
}

if (!function_exists('getSiswa')) {
    /**
     * Helper untuk mendapatkan nilai setting berdasarkan key
     *
     * @param string $key
     * @return string|null
     */
    function getSiswa($nisn)
    {
        return Siswa::where('nisn', $nisn)->first();
    }
}
