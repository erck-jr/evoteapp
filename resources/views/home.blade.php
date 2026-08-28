<!DOCTYPE html>
<html lang="en">
@include('layouts.partials.head')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap');
    
    .box-area {
        max-width: 1050px;
        min-height: 580px;
        font-family: 'Outfit', sans-serif;
    }
    .left-panel {
        background-image: linear-gradient(180deg, rgba(8, 20, 39, 0.8) 0%, rgba(5, 12, 24, 0.95) 100%), url('{{ asset('assets/img/bg-evote.jpeg') }}');
        background-size: cover;
        background-position: center;
        border-radius: 1.25rem 0 0 1.25rem;
    }
    .right-panel {
        background: #ffffff;
        border-radius: 0 1.25rem 1.25rem 0;
    }
    .btn-gradient-primary {
        background: linear-gradient(135deg, #0f5ef7 0%, #0c46b8 100%);
        border: none;
        color: white;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(15, 94, 247, 0.3);
        color: white;
    }
    .btn-portal-secondary {
        border: 2px solid #e9ecef;
        background: #ffffff;
        color: #495057;
        transition: all 0.2s;
    }
    .btn-portal-secondary:hover {
        background: #f8f9fa;
        border-color: #ced4da;
        color: #212529;
        transform: translateY(-2px);
    }
    .backdrop-blur {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    @media (max-width: 768px) {
        .left-panel {
            border-radius: 1.25rem 1.25rem 0 0;
            min-height: 380px;
        }
        .right-panel {
            border-radius: 0 0 1.25rem 1.25rem;
        }
    }
    .title-line {
        height: 4px;
        width: 60px;
        background-color: #0f5ef7;
        border-radius: 2px;
    }
    .badge-premium {
        background-color: rgba(15, 94, 247, 0.15);
        color: #6ea8fe;
        border: 1px solid rgba(15, 94, 247, 0.3);
    }
</style>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-0 m-0" 
      style="background-image: url('{{ asset('assets/img/bg-web.jpg') }}'); background-size: cover; background-position: center; overflow-x: hidden;">

    <div class="container d-flex justify-content-center align-items-center py-4 my-auto">
        <div class="row box-area shadow-lg rounded-4 overflow-hidden w-100">
            <!-- Kolom Kiri (Visual & Info Pengumuman) -->
            <div class="col-12 col-md-6 left-panel p-4 p-lg-5 d-flex flex-column justify-content-between text-white">
                <div>
                    <span class="badge badge-premium px-3 py-2 rounded-pill mb-3 text-uppercase fw-semibold" style="letter-spacing: 1px;">
                        <i class="fa-solid fa-check-to-slot me-1"></i> Aplikasi E-Voting
                    </span>
                    <h1 class="display-6 fw-bold text-white mb-3" style="line-height: 1.2;">
                        {{ getDataSekolah('nama_sekolah') }}
                    </h1>
                    <p class="text-white-50 fs-6">
                        Gunakan hak suara Anda secara rahasia, jujur, dan adil untuk menentukan masa depan OSIS periode ini.
                    </p>
                </div>

                <!-- Box Status Pengumuman -->
                <div class="mt-4">
                    @if(getDataSekolah('show_hasil'))
                        <!-- Hasil Sudah Diumumkan -->
                        <div class="p-4 rounded-4 backdrop-blur shadow-sm">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge bg-success p-2 rounded-circle me-3">
                                    <i class="fa-solid fa-chart-simple text-white"></i>
                                </span>
                                <div>
                                    <h5 class="fw-bold mb-0 text-white">Hasil Pemilihan Dibuka</h5>
                                    <small class="text-white-50">Tahun Pelajaran {{ $periodeActive->tapel ?? '' }}</small>
                                </div>
                            </div>
                            <p class="text-white-50 small mb-3">
                                Panitia telah merilis hasil perhitungan suara pemilihan Ketua dan Wakil Ketua OSIS secara langsung.
                            </p>
                            <a href="{{ route('pengumuman') }}" class="btn btn-gradient-primary btn-sm rounded-pill px-4 fw-bold">
                                Lihat Hasil Pemilihan <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @else
                        <!-- Hasil Belum Diumumkan -->
                        <div class="p-4 rounded-4 backdrop-blur shadow-sm border border-warning border-opacity-25">
                            <div class="d-flex align-items-center mb-3">
                                <span class="badge bg-warning p-2 rounded-circle me-3">
                                    <i class="fa-solid fa-lock text-dark"></i>
                                </span>
                                <div>
                                    <h5 class="fw-bold mb-0 text-warning">Perhitungan Suara Berlangsung</h5>
                                    <small class="text-white-50">Tahun Pelajaran {{ $periodeActive->tapel ?? '' }}</small>
                                </div>
                            </div>
                            <p class="text-white-50 small mb-0">
                                Hasil perolehan suara belum dipublikasikan oleh Panitia Sekolah. Hasil pemungutan suara akan dirilis segera setelah proses pemilihan selesai sepenuhnya.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan (Portal Akses/Login) -->
            <div class="col-12 col-md-6 right-panel p-4 p-lg-5 d-flex flex-column justify-content-center">
                <div class="px-md-3">
                    
                    @if(session()->has('siswa_nisn') || Auth::check())
                        <!-- State: Sudah Login -->
                        <h2 class="fw-extrabold text-dark mb-1" style="font-size: 2.25rem; font-weight: 800; letter-spacing: 0.5px;">HELLO!</h2>
                        <div class="title-line mb-4"></div>
                        <p class="text-secondary mb-4">Anda telah tersambung ke sistem E-Voting.</p>
                        
                        <div class="p-3 rounded-4 bg-light border border-light-subtle d-flex align-items-center mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fa-solid fa-user-check fs-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="fw-bold mb-0 text-dark text-truncate">
                                    {{ session()->has('siswa_nisn') ? getSiswa(session('siswa_nisn'))->nama : ucwords(Auth::user()->name) }}
                                </h6>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle small mt-1">
                                    <i class="fa-solid {{ session()->has('siswa_nisn') ? 'fa-graduation-cap' : 'fa-user-tie' }} me-1"></i>
                                    {{ session()->has('siswa_nisn') ? 'Siswa / Pemilih' : 'Administrator / Panitia' }}
                                </span>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <a href="{{ session()->has('siswa_nisn') ? route('siswa.dashboard') : route('admin.dashboard') }}" 
                               class="btn btn-gradient-primary btn-lg rounded-pill fw-bold py-3 shadow-sm d-flex justify-content-center align-items-center">
                                <span>Masuk ke Dashboard</span>
                                <i class="fa-solid fa-circle-arrow-right ms-2"></i>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="d-grid">
                                @csrf
                                <button type="submit" class="btn btn-portal-secondary btn-lg rounded-pill fw-bold py-3">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar / Log Out
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- State: Belum Login (Dynamic Forms) -->
                        
                        <!-- 1. PORTAL MENU -->
                        <div id="portal-menu">
                            <h2 class="fw-extrabold text-dark mb-1" style="font-size: 2.25rem; font-weight: 800; letter-spacing: 0.5px;">HELLO!</h2>
                            <div class="title-line mb-4"></div>
                            <p class="text-secondary mb-4">Silakan masuk menggunakan akun Anda untuk memulai proses e-voting atau mengelola sistem.</p>

                            <div class="d-grid gap-3">
                                <!-- Login Siswa (Utama) -->
                                <button onclick="showSection('siswa-login-section')" 
                                        class="btn btn-gradient-primary btn-lg rounded-pill fw-bold py-3 px-4 d-flex justify-content-between align-items-center shadow-sm">
                                    <span>LOGIN SISWA</span>
                                    <span class="bg-white bg-opacity-20 rounded-circle p-1 px-2"><i class="fa-solid fa-arrow-right"></i></span>
                                </button>

                                <!-- Login Admin (Sekunder) -->
                                <button onclick="showSection('admin-login-section')" 
                                        class="btn btn-portal-secondary btn-lg rounded-pill fw-bold py-3 px-4 d-flex justify-content-between align-items-center">
                                    <span>LOGIN ADMIN / PANITIA</span>
                                    <span class="bg-light border rounded-circle p-1 px-2"><i class="fa-solid fa-user-gear"></i></span>
                                </button>
                            </div>

                            <div class="mt-4 pt-3 border-top text-center text-muted small">
                                Mengalami kendala? Silakan hubungi Panitia Pemilihan di sekolah Anda.
                            </div>
                        </div>

                        <!-- 2. FORM LOGIN SISWA -->
                        <div id="siswa-login-section" class="d-none">
                            <h2 class="fw-extrabold text-dark mb-1" style="font-size: 2.25rem; font-weight: 800; letter-spacing: 0.5px;">LOGIN SISWA</h2>
                            <div class="title-line mb-4"></div>
                            <p class="text-secondary mb-4">Silakan masukkan NISN dan OTP Anda untuk berpartisipasi.</p>

                            <form action="{{ route('siswa.verify.otp') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="nisn" class="form-label text-secondary small fw-bold">Nomor Induk Siswa Nasional (NISN)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-secondary border-end-0"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" name="nisn" id="nisn" class="form-control bg-light border-start-0" placeholder="Contoh: 12345678" value="{{ old('nisn') }}" required>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label for="otp" class="form-label text-secondary small fw-bold">6-Digit Kode OTP</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-secondary border-end-0"><i class="fa-solid fa-key"></i></span>
                                        <input type="text" name="otp" id="otp" class="form-control bg-light border-start-0" placeholder="Masukkan 6 digit kode" maxlength="6" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-gradient-primary btn-lg rounded-pill fw-bold py-3 shadow-sm">
                                        MASUK <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                                    </button>
                                    <button type="button" onclick="showSection('portal-menu')" class="btn btn-portal-secondary btn-lg rounded-pill fw-bold py-3">
                                        <i class="fa-solid fa-chevron-left me-2"></i> KEMBALI
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- 3. FORM LOGIN ADMIN / PANITIA -->
                        <div id="admin-login-section" class="d-none">
                            <h2 class="fw-extrabold text-dark mb-1" style="font-size: 2.25rem; font-weight: 800; letter-spacing: 0.5px;">PANITIA</h2>
                            <div class="title-line mb-4"></div>
                            <p class="text-secondary mb-4">Portal login untuk administrator dan operator sekolah.</p>

                            <form action="{{ route('admin.login') }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="username" class="form-label text-secondary small fw-bold">Alamat Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-secondary border-end-0"><i class="fa-solid fa-envelope"></i></span>
                                        <input type="email" name="username" id="username" class="form-control bg-light border-start-0" placeholder="nama@sekolah.sch.id" value="{{ old('username') }}" required>
                                    </div>
                                </div>
                                <div class="form-group mb-4">
                                    <label for="password" class="form-label text-secondary small fw-bold">Kata Sandi</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-secondary border-end-0"><i class="fa-solid fa-lock"></i></span>
                                        <input type="password" name="password" id="password" class="form-control bg-light border-start-0" placeholder="Masukkan password" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-gradient-primary btn-lg rounded-pill fw-bold py-3 shadow-sm">
                                        MASUK <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                                    </button>
                                    <button type="button" onclick="showSection('portal-menu')" class="btn btn-portal-secondary btn-lg rounded-pill fw-bold py-3">
                                        <i class="fa-solid fa-chevron-left me-2"></i> KEMBALI
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('layouts.partials.scripts')
    
    <script>
        function showSection(sectionId) {
            document.getElementById('portal-menu').classList.add('d-none');
            document.getElementById('siswa-login-section').classList.add('d-none');
            document.getElementById('admin-login-section').classList.add('d-none');

            document.getElementById(sectionId).classList.remove('d-none');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Auto-open sections on load depending on URL query or Laravel errors
            @if($errors->has('username') || $errors->has('password') || $errors->has('email'))
                showSection('admin-login-section');
            @elseif($errors->has('nisn') || $errors->has('otp') || session('error'))
                showSection('siswa-login-section');
            @elseif(request('login') == 'siswa')
                showSection('siswa-login-section');
            @elseif(request('login') == 'admin')
                showSection('admin-login-section');
            @else
                showSection('portal-menu');
            @endif
        });
    </script>
</body>
</html>
