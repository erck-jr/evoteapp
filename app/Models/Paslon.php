<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paslon extends Model
{
    protected $table = 'paslon';
    protected $fillable = [
        'no_urut',
        'id_siswa_ketua',
        'id_siswa_wakil',
        'gambar_paslon',
        'visi_misi',
        'periode_paslon'
    ];

    public function ketua()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa_ketua');
    }

    public function wakil()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa_wakil');
    }

    public function period()
    {
        return $this->belongsTo(Period::class, 'periode_paslon');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'id_paslon');
    }
}
