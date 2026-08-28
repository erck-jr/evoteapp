<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Vote;
use App\Models\Siswa;
use App\Models\Paslon;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    private function getSiswa()
    {
        return Siswa::where('nisn', session('siswa_nisn'))->first();
    }

    public function home()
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
        $siswa = $this->getSiswa();
        return view ('siswa.dashboard', compact('jumlahSiswa','periodeActive','hasilVotes','jumlahSiswaVote','siswa'));
    }

    public function startVote()
    {
        $siswa = $this->getSiswa();
        $periodeActive = Period::where('is_active', true)->first();
        $allPaslon = Paslon::where('periode_paslon',$periodeActive->id)->get();

        if($siswa->has_voted){
            return redirect()->route('siswa.dashboard')->with('error', 'Anda Telah Memilih');
        }


        return view('siswa.votes.index',compact('periodeActive','siswa','allPaslon'));

    }
    public function saveVote(Request $request)
    {
        $request->validate([
            'id_paslon' => 'required|exists:paslon,id',
        ]);

        $siswa = $this->getSiswa();
        $periodeActive = Period::where('is_active', true)->first();

        if($siswa->has_voted){
            return redirect()->route('siswa.dashboard')->with('error', 'Anda Telah Memilih');
        }

        try {
            Vote::create([
                'nisn' => $siswa->nisn,
                'id_paslon' => $request->id_paslon,
                'id_period' => $periodeActive->id,
            ]);
            $siswa->update([
                'has_voted' => true,
            ]);
        } catch (Exception $e) {
            return redirect()->route('siswa.dashboard')->with('error', $e->getMessage());
        }

        return redirect()->route('siswa.dashboard')->with('success', 'Terima Kasih Pilihan anda telah disimpan');
    }
}
