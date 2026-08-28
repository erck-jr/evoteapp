<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vote;
use App\Models\Period;
use App\Models\Paslon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Siswa;

class VoteController extends Controller
{
    public function index()
    {
        $periodeActive = Period::where('is_active', true)->first();
        
        $hasilVotes = Paslon::where('periode_paslon', $periodeActive->id)
            ->withCount('votes')
            ->get()
            ->map(function($paslon) {
                return (object)[
                    'id_paslon' => $paslon->id,
                    'total' => $paslon->votes_count,
                    'paslon' => $paslon
                ];
            });

        $jumlahSiswaVote = Vote::select('nisn')->distinct()->count();
        $siswa = new Siswa();
        $allSiswaWithVotes = $siswa->getAllSiswaWithVote($periodeActive->id);
        $jumlahSiswa = $allSiswaWithVotes->count();
        return view('admin.votes.index', compact('hasilVotes','periodeActive','jumlahSiswaVote','allSiswaWithVotes','jumlahSiswa'));
    }

    public function otpIndex()
    {
        $periodeActive = Period::where('is_active', true)->first();
        if (!$periodeActive) {
            return redirect()->back()->with('error', 'Tidak ada periode pemilihan yang aktif.');
        }

        $allSiswaWithVotes = Siswa::with(['votes' => function($query) use ($periodeActive) {
                $query->where('id_period', $periodeActive->id);
            }, 'kelas'])
            ->get()
            ->map(function($siswa) {
                $siswa->sudah_memilih = $siswa->votes !== null;
                $siswa->status = $siswa->votes ? 'Sudah Memilih' : 'Belum Memilih';
                return $siswa;
            });

        return view('admin.otp.index', compact('allSiswaWithVotes', 'periodeActive'));
    }

    public function generateAllOtp()
    {
        $periodeActive = Period::where('is_active', true)->first();
        if (!$periodeActive) {
            return redirect()->back()->with('error', 'Tidak ada periode pemilihan yang aktif.');
        }

        // Ambil semua siswa yang belum memilih (has_voted = false) dan otp_code-nya masih null
        $studentsToGenerate = Siswa::where('has_voted', false)
            ->whereNull('otp_code')
            ->get();

        if ($studentsToGenerate->isEmpty()) {
            return redirect()->back()->with('error', 'Semua siswa yang belum memilih sudah memiliki OTP aktif.');
        }

        $count = 0;
        DB::transaction(function() use ($studentsToGenerate, &$count) {
            foreach ($studentsToGenerate as $student) {
                $otp = rand(100000, 999999);
                $student->update([
                    'otp_code' => $otp,
                    'otp_expires_at' => null,
                ]);
                $count++;
            }
        });

        return redirect()->back()->with('success', "Berhasil membuat OTP untuk {$count} siswa.");
    }

    public function printCards()
    {
        $periodeActive = Period::where('is_active', true)->first();
        if (!$periodeActive) {
            return redirect()->back()->with('error', 'Tidak ada periode pemilihan yang aktif.');
        }

        // Ambil siswa yang belum memilih dan sudah punya OTP
        $siswaList = Siswa::with('kelas')
            ->where('has_voted', false)
            ->whereNotNull('otp_code')
            ->get();

        return view('admin.otp.print', compact('siswaList', 'periodeActive'));
    }
}
