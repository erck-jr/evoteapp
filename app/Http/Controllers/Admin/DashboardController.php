<?php

namespace App\Http\Controllers\Admin;

use App\Models\Vote;
use App\Models\Siswa;
use App\Models\Paslon;
use App\Models\Period;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function home()
    {
        if (!Auth::check()) {
           return redirect()->route('admin.login');
        }

        $jumlahSiswa = Siswa::count();
        $jumlahL = Siswa::where('jenis_kelamin','L')->count();
        $jumlahP = Siswa::where('jenis_kelamin','P')->count();
        $jumlahPaslon = Paslon::whereHas('period', function($query){
            $query->where('is_active', true);
        })->count();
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

        return view ('admin.dashboard', compact('jumlahSiswa','jumlahPaslon',
                                                'periodeActive','hasilVotes','jumlahSiswaVote',
                                                'jumlahL','jumlahP'));
    }
}
