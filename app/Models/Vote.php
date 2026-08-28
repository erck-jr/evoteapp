<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $table = 'vote';
    protected $fillable = ['nisn', 'id_paslon', 'id_period'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    public function paslon()
    {
        return $this->belongsTo(Paslon::class, 'id_paslon');
    }

    public function period()
    {
        return $this->belongsTo(Period::class, 'id_period');
    }
}
