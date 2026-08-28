@extends('layouts.app')

@section('title', 'Hasil Pemilihan')

@section('custom-css')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap');
    
    .pengumuman-container {
        font-family: 'Outfit', sans-serif;
        max-width: 1100px;
        margin: auto;
    }
    .paslon-card {
        border: none;
        border-radius: 1rem;
        transition: transform 0.2s, box-shadow 0.2s;
        overflow: hidden;
        background: #ffffff;
    }
    .paslon-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }
    .img-container {
        position: relative;
        height: 240px;
        background-color: #f1f3f5;
        overflow: hidden;
    }
    .paslon-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    .paslon-card:hover .paslon-img {
        transform: scale(1.05);
    }
    .no-urut-badge {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: #0f5ef7;
        color: white;
        font-weight: 800;
        font-size: 1.25rem;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        box-shadow: 0 4px 8px rgba(15, 94, 247, 0.3);
    }
</style>
@endsection

@section('content')
<div class="container py-4 pengumuman-container">
    <!-- Tombol Kembali -->
    <div class="mb-4">
        <a href="{{ url('/') }}" class="btn btn-light rounded-pill px-4 py-2 shadow-sm text-secondary fw-semibold">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>

    <!-- Judul Header Halaman -->
    <div class="text-center mb-5">
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-2 text-uppercase fw-semibold" style="letter-spacing: 1px;">
            Laporan Hasil Suara
        </span>
        <h1 class="display-5 fw-bold text-dark mb-2">Hasil Perolehan Suara Pemilihan</h1>
        <p class="text-secondary fs-5">Tahun Pelajaran {{ $periodeActive->tapel ?? '' }} - {{ getDataSekolah('nama_sekolah') }}</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Kolom Kiri: Visualisasi Chart.js -->
        <div class="col-12 col-lg-7 d-flex">
            <div class="card w-100 border-0 shadow-sm rounded-4 p-4 bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Grafik Perolehan</h4>
                        <div class="form-group d-flex align-items-center" style="max-width: 180px;">
                            <label for="tipeCart" class="form-label text-nowrap me-2 my-auto text-secondary small">Tipe:</label>
                            <select id="tipeCart" class="form-select form-select-sm rounded-pill" onchange="gantiTipeCart(this)">
                                <option value="pie" selected>Pie Chart</option>
                                <option value="bar">Bar Chart</option>
                                <option value="doughnut">Doughnut</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="position-relative d-flex justify-content-center align-items-center mb-4" style="min-height: 280px; max-height: 320px;">
                        <canvas id="hasilVoteChart" style="max-width: 100%; height: 100%;"></canvas>
                    </div>
                </div>

                <!-- Info Partisipasi Pemilih -->
                <div class="pt-4 border-top mt-auto">
                    <h6 class="fw-bold text-secondary mb-2">Tingkat Partisipasi Pemilih</h6>
                    <div class="progress rounded-pill mb-3" style="height: 12px;">
                        @php
                            $percentage = $jumlahSiswa > 0 ? ($jumlahSiswaVote / $jumlahSiswa) * 100 : 0;
                        @endphp
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" 
                             style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">
                            Telah Memilih: <strong>{{ $jumlahSiswaVote }}</strong> dari {{ $jumlahSiswa }} siswa
                        </span>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                            {{ number_format($percentage, 2) }}% Partisipasi
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Rincian Angka & Persentase Paslon -->
        <div class="col-12 col-lg-5 d-flex">
            <div class="card w-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                <h4 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-list-ol me-2 text-primary"></i>Rincian Suara</h4>
                <div class="d-flex flex-column gap-3">
                    @foreach($hasilVotes as $hasil)
                        @php
                            $paslonPercent = $jumlahSiswaVote > 0 ? ($hasil->total / $jumlahSiswaVote) * 100 : 0;
                        @endphp
                        <div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px; min-width: 36px;">
                                    {{ $hasil->paslon->no_urut }}
                                </div>
                                <div class="overflow-hidden">
                                    <h6 class="fw-bold mb-0 text-dark text-truncate" style="font-size: 0.95rem;">
                                        {{ $hasil->paslon->ketua->nama }} & {{ $hasil->paslon->wakil->nama }}
                                    </h6>
                                    <small class="text-secondary">{{ $hasil->total }} Suara</small>
                                </div>
                            </div>
                            <div>
                                <span class="badge bg-primary text-white rounded-pill px-3 py-1 fw-semibold">
                                    {{ number_format($paslonPercent, 1) }}%
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Barisan Kartu Paslon Lengkap -->
    <h3 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-users-viewfinder me-2 text-primary"></i>Profil Pasangan Calon</h3>
    <div class="row g-4">
        @foreach($hasilVotes as $hasil)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card paslon-card shadow-sm h-100 border">
                    <div class="img-container">
                        <img src="{{ asset('storage/images/paslon/' . $hasil->paslon->gambar_paslon) }}" class="paslon-img" alt="Foto Paslon">
                        <div class="no-urut-badge">{{ $hasil->paslon->no_urut }}</div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold text-dark mb-3 text-center" style="font-size: 1.1rem; min-height: 48px;">
                                {{ $hasil->paslon->ketua->nama }} <br> & <br> {{ $hasil->paslon->wakil->nama }}
                            </h5>
                            
                            <div class="border-top pt-3 mt-3">
                                <div class="mb-2">
                                    <small class="text-secondary d-block">Visi & Misi:</small>
                                    <p class="text-muted small mb-0" style="display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                        {{ $hasil->paslon->visi_misi }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('assets/js/hasil-chart.js') }}"></script>
<script>
    // Config Chart.js
    const labels = [
        @foreach ($hasilVotes as $hasil)
            "PASLON {{ $hasil->paslon->no_urut }}",
        @endforeach
    ];
    const dataValues = [
        @foreach ($hasilVotes as $hasil)
            {{ $hasil->total }},
        @endforeach
    ];

    function gantiTipeCart(tipeSelect){
        generateChart('hasilVoteChart', labels, dataValues, tipeSelect.value);
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tipeCart = document.getElementById('tipeCart');
        generateChart('hasilVoteChart', labels, dataValues, tipeCart.value);
    });
</script>
@endsection
