@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')
<div class="row w-100">
    <div class="col-xl-6 col-xxl-5 d-flex">
        <div class="row w-100">
            <div class="col-12">
                <div class="card">
                    <div class="card-body bg-light rounded-4 shadow-4">
                        <div class="row">
                            <div class="col mt-0">
                                <span class="card-title text-dark">Total Suara Masuk</span>
                            </div>
                            <div class="col-auto">
                                <h3 class="fa-solid fa-square-poll-vertical text-dark"></h3>
                            </div>
                            <h1 class="mt-1 mb-3 text-dark">{{ $jumlahSiswaVote }}</h1>
                            <p class="text-muted">dari total {{ $jumlahSiswa }} Siswa
                            ( {{ number_format(($jumlahSiswaVote/$jumlahSiswa)*100, 2) }}% )</p>
                            <a class="link text-dark" href="{{ route('admin.vote.index') }}">Lihat Hasil Lengkap</a>
                        </div>
                    </div>
                </div>
            </div>
            @php
                $cards = [
                    [
                        'title' => 'Total DPT Siswa', 'bg' => 'info' , 'text' => 'white',
                        'data' => $jumlahSiswa, 'link' => route('admin.siswa.index'),'icon' => 'people-group'
                    ],
                    [
                        'title' => 'Laki-Laki', 'bg' => 'success' , 'text' => 'white',
                        'data' => $jumlahL, 'link' => route('admin.siswa.index'), 'icon' => 'mars'
                    ],
                    [
                        'title' => 'Total Paslon', 'bg' => 'warning' , 'text' => 'dark',
                        'data' => $jumlahPaslon, 'link' => '#', 'icon' => 'people-arrows'
                    ],
                    [
                        'title' => 'Perempuan', 'bg' => 'danger' , 'text' => 'white',
                        'data' => $jumlahP, 'link' => route('admin.siswa.index'), 'icon' => 'venus'
                    ],
                ];
            @endphp
            @foreach (collect($cards)->chunk(2) as $chunk)
                <div class="col-sm-6">
                @foreach ($chunk as $card)
                        <div class="card">
                            <div class="card-body bg-{{ $card['bg'] }} rounded-3">
                                <div class="row">
                                    <div class="col mt-0">
                                        <span class="card-title text-{{ $card['text'] }}">{{ $card['title'] }}</span>
                                    </div>
                                    <div class="col-auto">
                                        <h3 class="fa-solid fa-{{ $card['icon'] }} text-{{ $card['text'] }}"></h3>
                                    </div>
                                    <h1 class="mt-1 mb-3 text-{{ $card['text'] }}">{{ $card['data'] }}</h1>
                                    <a class="link text-{{ $card['text'] }}" href="{{ $card['link'] }}">Lihat Semua</a>
                                </div>
                            </div>
                        </div>
                @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-xl-6 col-xxl-7 d-flex rounded-4">
        <div class="card flex-fill w-100 bg-white shadow-4 rounded-4">
            <div class="card-body">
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
