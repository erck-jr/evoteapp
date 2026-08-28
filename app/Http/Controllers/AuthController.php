<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Vote;
use App\Models\Siswa;
use App\Models\Paslon;
use App\Models\Period;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /* ====================== LOGIN SISWA ====================== */

    public function showSiswaLoginForm()
    {
        return redirect('/?login=siswa');
    }

    public function getOtp(string $nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->first();
        if(!$siswa){
            return new JsonResponse([
                'errors' => 'nisn tidak sesuai/tidak ditemukan',
            ], 404);
        }

        $otp = rand(100000, 999999);
        $expire_at = Carbon::now()->addMinutes(5);

        $siswa->update([
            'otp_code' => $otp,
            'otp_expires_at' => $expire_at,
        ]);

        return new JsonResponse([
            'otp' => $otp,
            'expire_at' => $expire_at->translatedFormat('d F Y H:i'),
        ], 200);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'nisn' => 'required|exists:siswa,nisn',
            'otp' => 'required',
        ],
        [
            'nisn.exists' => 'NISN Siswa tidak ditemukan',
        ]
        );

        $siswa = Siswa::where('nisn', $request->nisn)->first();
        
        if($siswa->otp_code !== $request->otp ){
            return redirect()->back()->with('error', 'OTP Tidak sesuai');
        }
        
        if(now()->greaterThan($siswa->otp_expires_at)){
            return redirect()->back()->with('error', 'OTP Kadaluarsa');
        }

        Session::put('siswa_nisn', $siswa->nisn);
        $siswa->update([
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);
        return redirect()->route('siswa.dashboard')->with('success', 'Login berhasil!');
        
    }

    /* ====================== LOGIN PANITIA ====================== */

    public function showAdminLoginForm()
    {
        return redirect('/?login=admin');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    /* ====================== LOGOUT ====================== */
    public function logout(Request $request)
    {
        $slug = 'admin';
        // logout untuk admin
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // logout untuk siswa
        if (Session::has('siswa_nisn')) {
            Session::forget('siswa_nisn');
            $slug = 'siswa';
        }

        return redirect()->route($slug.'.login')->with('success', 'Berhasil logout.');
    }

    public function siswaDashboard()
    {
        if (!Session::has('siswa_nisn')) {
            return redirect()->route('siswa.login');
        }
        return view('siswa.dashboard');
    }
}
