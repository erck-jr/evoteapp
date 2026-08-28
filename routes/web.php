<?php

use App\Http\Controllers\Admin\BeritaAcaraController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SiswaMiddleware;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\PaslonController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\VoteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/pengumuman', [HomeController::class, 'pengumuman'])->name('pengumuman');

//handle Login
Route::get('/login', function(){
    if(Auth::check()){
        return redirect()->route('admin.dashboard');
    }

    if(Session::has('siswa_nisn')){
        return redirect()->route('siswa.dashboard');
    }

    return redirect()->route('admin.login.form');
})->name('login');

// Login Siswa
Route::get('/login/siswa', [AuthController::class, 'showSiswaLoginForm'])->name('siswa.login');
Route::post('/login/siswa/verify-otp', [AuthController::class, 'verifyOtp'])->name('siswa.verify.otp');

// Login Admin
Route::get('/login/admin', [AuthController::class, 'showAdminLoginForm'])->name('admin.login.form');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('admin.login')->middleware('throttle:login');

// Logout (shared)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'home'])->name('admin.dashboard');
    //kelas
    Route::resource('kelas', KelasController::class)->except(['create','edit','show','update'])->names('admin.kelas');
    //siswa
    Route::resource('siswa', SiswaController::class)->except(['create','edit','show','update'])->names('admin.siswa');
    Route::get('/siswa/template', [SiswaController::class, 'downloadTemplate'])->name('admin.siswa.template');
    Route::post('siswa/import',[SiswaController::class, 'importBulkSiswa'])->name('admin.siswa.import');
    Route::resource('periods', PeriodController::class)->except(['create','edit','show','update'])->names('admin.periods');
    Route::resource('paslon',PaslonController::class)->names('admin.paslon');
    Route::get('/otp/{nisn}',[AuthController::class, 'getOtp'])->name('admin.getOTP');
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('admin.setting');
    Route::put('/pengaturan',[SettingController::class, 'update'])->name('admin.setting.update');
    Route::get('/user',[SettingController::class, 'user'])->name('admin.user.index');
    Route::put('/user',[SettingController::class,'updateUser'])->name('admin.user.update');
    Route::put('/user/pengumuman/',[SettingController::class,'setPengumuman'])->name('admin.user.pengumuman');
    Route::get('/votes',[VoteController::class, 'index'])->name('admin.vote.index');
    
    // OTP Management Routes
    Route::get('/otp-management', [VoteController::class, 'otpIndex'])->name('admin.otp.index');
    Route::post('/otp-management/generate-all', [VoteController::class, 'generateAllOtp'])->name('admin.otp.generateAll');
    Route::get('/otp-management/print', [VoteController::class, 'printCards'])->name('admin.otp.print');

    Route::get('/ba',[BeritaAcaraController::class, 'index'])->name('admin.ba.index');
    Route::put('/ba',[BeritaAcaraController::class,'update'])->name('admin.ba.update');
    Route::get('/ba/download/{id}',[BeritaAcaraController::class, 'downloadWord'])->name('admin.ba.download');
    Route::post('/ba/template',[BeritaAcaraController::class,'uploadTemplate'])->name('admin.ba.upload');

});

Route::prefix('siswa')->middleware(SiswaMiddleware::class)->group(function(){
    Route::get('/dashboard', [SiswaDashboardController::class,'home'])->name('siswa.dashboard');
    Route::get('/votes',[SiswaDashboardController::class, 'startVote'])->name('siswa.votes');
    Route::post('/votes',[SiswaDashboardController::class, 'saveVote'])->name('siswa.votes.save');
});





