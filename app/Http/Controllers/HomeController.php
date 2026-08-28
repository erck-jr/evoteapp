<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Siswa;
use App\Models\Period;
use App\Models\Paslon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $jumlahSiswa = Siswa::count();
        $periodeActive = Period::where('is_active', true)->first();
        
        $hasilVotes = $periodeActive ? Paslon::where('periode_paslon', $periodeActive->id)
            ->withCount('votes')
            ->get()
            ->map(function($paslon) {
                return (object)[
                    'id_paslon' => $paslon->id,
                    'total' => $paslon->votes_count,
                    'paslon' => $paslon
                ];
            }) : collect();

        $jumlahSiswaVote = Vote::select('nisn')->distinct()->count();
        return view ('home', compact('jumlahSiswa','periodeActive','hasilVotes','jumlahSiswaVote'));
    }

    public function pengumuman()
    {
        if (!getDataSekolah('show_hasil')) {
            return redirect('/')->with('error', 'Pengumuman hasil pemilihan belum dibuka oleh panitia.');
        }

        $jumlahSiswa = Siswa::count();
        $periodeActive = Period::where('is_active', true)->first();
        
        $hasilVotes = $periodeActive ? Paslon::where('periode_paslon', $periodeActive->id)
            ->withCount('votes')
            ->get()
            ->map(function($paslon) {
                return (object)[
                    'id_paslon' => $paslon->id,
                    'total' => $paslon->votes_count,
                    'paslon' => $paslon
                ];
            }) : collect();

        $jumlahSiswaVote = Vote::select('nisn')->distinct()->count();
        return view('pengumuman', compact('jumlahSiswa', 'periodeActive', 'hasilVotes', 'jumlahSiswaVote'));
    }
}
