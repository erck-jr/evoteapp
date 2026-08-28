<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $table = 'periods';

    protected $fillable = ['tapel', 'is_active'];

    public function paslon()
    {
        return $this->hasMany(Paslon::class, 'periode_paslon');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'id_period');
    }
}
