<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Login Siswa - E-Vote</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap');
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        
        /* Grid Container Kartu */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        /* Gaya Kartu Login */
        .login-card {
            background-color: #ffffff;
            border: 2px dashed #343a40;
            border-radius: 12px;
            padding: 20px;
            position: relative;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-column: column;
            justify-content: space-between;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .card-header-logo {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #212529;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        
        .school-logo {
            width: 45px;
            height: 45px;
            object-fit: contain;
            margin-right: 12px;
        }
        
        .card-header-title {
            font-weight: 800;
            font-size: 0.95rem;
            color: #212529;
            line-height: 1.2;
            text-transform: uppercase;
        }
        
        .card-info {
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 6px;
        }
        
        .info-label {
            width: 80px;
            font-weight: 600;
            color: #495057;
        }
        
        .info-val {
            color: #212529;
            font-weight: 500;
        }
        
        /* Kotak Kode OTP */
        .otp-container {
            background-color: #f8f9fa;
            border: 2px solid #212529;
            border-radius: 8px;
            text-align: center;
            padding: 12px;
            margin-bottom: 12px;
        }
        
        .otp-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: #495057;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        
        .otp-code {
            font-size: 1.8rem;
            font-weight: 800;
            color: #0d6efd;
            letter-spacing: 4px;
            line-height: 1;
        }
        
        .card-instructions {
            font-size: 0.75rem;
            color: #6c757d;
            text-align: center;
            line-height: 1.4;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }

        /* Desain Print Khusus */
        @media print {
            body {
                background-color: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .cards-grid {
                gap: 15px !important;
                max-width: 100% !important;
            }
            .login-card {
                border: 2px dashed #000000 !important;
                background-color: #ffffff !important;
                box-shadow: none !important;
            }
            .otp-container {
                background-color: #f8f9fa !important;
                border: 2px solid #000000 !important;
            }
            .otp-code {
                color: #000000 !important;
            }
            @page {
                size: A4;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body>

    <!-- Bar Notifikasi Cetak / No Print -->
    <div class="container my-3 no-print">
        <div class="card shadow-sm border-0">
            <div class="card-body bg-white d-flex justify-content-between align-items-center rounded-3">
                <div>
                    <h5 class="fw-bold mb-1"><i class="fa-solid fa-print me-2 text-primary"></i>Siap Cetak Kartu Akun</h5>
                    <p class="text-muted small mb-0">Ditemukan <strong>{{ $siswaList->count() }}</strong> kartu akun siswa yang belum menggunakan hak pilihnya dan memiliki OTP aktif.</p>
                </div>
                <button onclick="window.print()" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
                    <i class="fa-solid fa-print me-1"></i> Cetak Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- Grid Kartu A4 -->
    <div class="cards-grid">
        @foreach($siswaList as $siswa)
            <div class="login-card">
                <div>
                    <!-- Header Kartu -->
                    <div class="card-header-logo">
                        <img src="{{ asset('storage/images/logo/'. getDataSekolah('logo_sekolah')) }}" class="school-logo" alt="Logo">
                        <div class="card-header-title">
                            Kartu Pemilih E-Vote <br>
                            <span class="text-muted small fw-normal">{{ getDataSekolah('nama_sekolah') }}</span>
                        </div>
                    </div>
                    
                    <!-- Informasi Siswa -->
                    <div class="card-info">
                        <div class="info-row">
                            <span class="info-label">Nama</span>
                            <span class="info-val">: {{ $siswa->nama }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Kelas</span>
                            <span class="info-val">: {{ $siswa->kelas->nama ?? '-' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">NISN</span>
                            <span class="info-val">: {{ $siswa->nisn }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- Kotak OTP -->
                    <div class="otp-container">
                        <div class="otp-label">Kode Token OTP Anda</div>
                        <div class="otp-code">{{ $siswa->otp_code }}</div>
                    </div>
                    
                    <!-- Petunjuk Singkat -->
                    <div class="card-instructions">
                        Buka portal E-Vote dan masuk menggunakan <strong>NISN</strong> & <strong>OTP</strong> di atas.<br>
                        <strong class="text-dark"><i class="fa-solid fa-circle-exclamation me-1"></i>Token OTP hanya berlaku untuk satu kali masuk (login).</strong>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pustaka Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
