<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataSekolah extends Model
{
    public $timestamps = false;

    protected $table = 'data_sekolah';

    protected $fillable = [
        'npsn',
        'nama_sekolah',
        'alamat',
        'nama_kepsek',
        'nip_kepsek',
        'logo_sekolah',
        'show_hasil',
        'kota'
    ];

    public static function getDataSekolah(string $key)
    {
        return static::query()->value($key);
    }
}
