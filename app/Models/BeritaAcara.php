<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaAcara extends Model
{
    protected $table = 'berita_acara';

    protected $fillable = [
        'nomor',
        'tanggal',
        'tempat_pemilihan',
        'nama_ttd',
        'jabatan_ttd',
        'nip_ttd',
        'waktu_mulai',
        'waktu_selesai'
    ];
}
