@extends('layouts.app')

@section('title','Dashboard Siswa')

@section('content')
<h1 class="h3 mb-3"><strong>Hallo, Selamat Datang ! {{ $siswa->nama }}</strong></h1>
<div class="row w-100">
    <div class="col-xl-6 col-xxl-5 d-flex">
        <div class="row w-100">
            <div class="col-12">
                <div class="card">
                    <div class="card-body bg-white rounded-4 shadow-4">
                        <div class="row">
                            <div class="col mt-0">
                                <span class="card-title text-dark">Total Suara Masuk</span>
                            </div>
                            <div class="col-auto">
                                <h3 class="fa-solid fa-square-poll-vertical text-white"></h3>
                            </div>
                            <h1 class="mt-1 mb-3 text-dark">{{ $jumlahSiswaVote }}</h1>
                            <p class="text-muted">dari total {{ $jumlahSiswa }} Siswa
                            ( {{ number_format(($jumlahSiswaVote/$jumlahSiswa)*100, 2) }}% )</p>
                        </div>
                    </div>
                </div>
                @if(!$siswa->has_voted)
                    <span>Anda Belum Melakukan Pemilihan</span>
                    <a href="{{ route('siswa.votes') }}" class="btn btn-primary ms-2"><i class="fas fa-bars-progress me-2"></i>Mulai Memilih</a>
                @else
                    <span class="badge bg-success fs-3">Anda Telah Memilih !!</span>
                    <p class="text-muted mt-3">Terima Kasih telah menggunakan hak pilih anda</p>
                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-xxl-7 d-flex rounded-4">
        <div class="card flex-fill w-100 bg-white shadow-4 rounded-4">
            <div class="card-body">
                @if(getDataSekolah('show_hasil'))
                <div class="row">
                    <div class="col mt-0">
                        <span class="card-title">Hasil Peroleh Suara Pemilihan Ketua/Wakil Ketua OSIS Periode {{ $periodeActive->tapel }}</span>
                    </div>
                    <div class="col-auto">
                        <h3 class="fa-solid fa-people-arrows"></h3>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group d-flex">
                        <label for="tipeCart" class="form-label text-nowrap me-2 my-auto">Tipe Cart : </label>
                        <select id="tipeCart" class="form-select" onchange="gantiTipeCart(this)">
                            <option value="pie" selected>Pie</option>
                            <option value="bar">Bar</option>
                            <option value="doughnut">Donat</option>
                        </select>
                    </div>
                    <canvas id="hasilVoteChart" class="chart"></canvas>
                </div>
                <div class="row mt-4">
                    <div class="col-auto">
                        <span class="text-dark">
                            Jumlah Siswa Telah Voting :
                            <strong>{{  $jumlahSiswaVote }}</strong> dari total {{ $jumlahSiswa }} Siswa
                            ( {{ number_format(($jumlahSiswaVote/$jumlahSiswa)*100, 2) }}% )
                        </span>
                    </div>
                </div>
                @else
                    <div class="row d-flex justify-content-center">
                        <div class="col-auto alert alert-warning my-auto">
                            <span class="fs-3">Pengumuman hasil belum diumumkan</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script src="{{ asset('assets/js/hasil-chart.js') }}"></script>
<script>
    const labels = [
        @foreach ($hasilVotes as $hasil)
            "{{ $hasil->paslon->ketua->nama }} & {{ $hasil->paslon->wakil->nama }}",
        @endforeach
    ];
    const cart = null;
    const dataValues = [
        @foreach ($hasilVotes as $hasil)
            {{ $hasil->total }},
        @endforeach
    ];
    function gantiTipeCart(tipeSelect){
        generateChart('hasilVoteChart', labels, dataValues,tipeSelect.value);
    }
    document.addEventListener('DOMContentLoaded', function() {
        const tipeCart = document.getElementById('tipeCart');
        generateChart('hasilVoteChart', labels, dataValues,tipeCart.value);
    });
</script>
@endsection
