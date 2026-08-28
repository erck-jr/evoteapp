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
}
