<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = [
        'nisn',
        'nama',
        'jenis_kelamin',
        'id_kelas',
        'otp_code',
        'otp_expires_at',
        'has_voted',
    ];

    protected $casts = [
        'otp_expires_at' => 'datetime',
        'has_voted' => 'boolean',
    ];

    // 🔗 Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    // 🔗 Relasi ke Paslon (jika dia ketua/wakil)
    public function paslonKetua()
    {
        return $this->hasOne(Paslon::class, 'id_siswa_ketua');
    }

    public function paslonWakil()
    {
        return $this->hasOne(Paslon::class, 'id_siswa_wakil');
    }

    // 🔗 Relasi ke Vote
    public function votes()
    {
        return $this->hasOne(Vote::class, 'nisn', 'nisn');
    }

    // METODE 2: Eager Loading dengan hasOne - PALING DIREKOMENDASIKAN untuk kasus ini
    public function getAllSiswaWithVote($periodId)
    {
        return Siswa::with(['votes' => function($query) use ($periodId) {
            $query->where('id_period', $periodId);
        }])
        ->select('id','nisn','nama','id_kelas','otp_code', 'otp_expires_at')
        ->get()
        ->map(function($siswa) {
            $siswa->sudah_memilih = $siswa->votes !== null;
            $siswa->status = $siswa->votes ? 'Sudah Memilih' : 'Belum Memilih';
            return $siswa;
        });
    }
}
