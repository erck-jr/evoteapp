@extends('layouts.app')

@section('title', 'Data Hasil Perhitungan Suara')

@section('content')
<div class="row">
    <div class="col-md-7 col-sm-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <strong>Data Rincian Vote Siswa</strong>
            </div>
            <div class="card-body table-responsive">
                <table class="table datatable w-100">
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                            <th>Token Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allSiswaWithVotes as $siswa)
                            <tr id="row-{{ $siswa->id }}">
                                <td>{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>
                                    <span class="badge bg-{{ $siswa->sudah_memilih ? 'success' : 'danger' }}">{{ $siswa->status }}</span>
                                </td>
                                <td>
                                    @if(!$siswa->sudah_memilih)
                                            <span class="badge bg-{{ $siswa->otp_code ? 'info' : 'warning' }}
                                                 text-white fs-5 otp_code">{{ $siswa->otp_code ?  $siswa->otp_code : 'Belum Ada'}}</span>
                                            <p class="m-0 p-0"><small class="text-muted expire_info">
                                                {{ $siswa->otp_expires_at ? 'Expire at : '.
                                                \Carbon\Carbon::parse($siswa->otp_expires_at)->translatedFormat('d F Y - H:i').' WIT' : '' }}</small></p>
                                    @else
                                        <span class="badge bg-secondary">Tidak Ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($siswa->sudah_memilih)
                                        <a href="#" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#hasilModal{{ $siswa->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    @else
                                        <a href="#"
                                            class="btn btn-success btn-sm generate-otp"
                                            data-id="{{ $siswa->id }}"
                                            data-nisn="{{ $siswa->nisn }}">
                                            Generate OTP
                                        </a>
                                    @endif
                                </td>
                            </tr>

                            @if($siswa->sudah_memilih)
                                <!-- Modal Hasil Siswa -->
                                <div class="modal fade" id="hasilModal{{ $siswa->id }}" tabindex="-1" aria-labelledby="hasilModalLabel{{ $siswa->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hasil Pilihan Siswa</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-4 form-group d-block">
                                                        <p>Nama Siswa</p>
                                                        <p>Status</p>
                                                        <p>Waktu Memilih</p>
                                                    </div>
                                                    <div class="col-md-8 form-group d-block">
                                                        <p>: {{ $siswa->nama }}</p>
                                                        <p>: <span class="badge bg-{{ $siswa->sudah_memilih ? 'success' : 'danger' }}">{{ $siswa->status }}</span>
                                                        </p>
                                                        <p>: {{ \Carbon\Carbon::parse($siswa->votes->created_at)->translatedFormat('d F Y - H:i') }} WIT</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5 col-sm-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <strong>Hasil Perolehan Suara</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col mt-0">
                        <span class="card-title">Hasil Peroleh Suara Pemilihan Sementara Ketua/Wakil Ketua OSIS Periode {{ $periodeActive->tapel }}</span>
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
                    <canvas id="hasilVoteChart" class="chart" width="400px"></canvas>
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
<script>
    $(document).ready(function () {
        $(".generate-otp").on("click", function(e) {
            e.preventDefault();

            let nisn = $(this).data("nisn");
            let id   = $(this).data("id");
            let row  = $("#row-" + id);

            $.ajax({
                url: "{{ url('admin/otp') }}/" + nisn,
                method: "GET",
                dataType: "json",
                success: function(response) {
                    // Update OTP di row yg sesuai
                    row.find(".otp_code").text(response.otp);
                    row.find(".otp_code").removeClass('bg-warning');
                    row.find(".otp_code").addClass('bg-info');
                    row.find(".expire_info").text("Expired at : " + response.expire_at + " WIT");

                    // Optional: alert sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'OTP telah Dibuat',
                        text: 'OTP berhasil dibuat'
                    });
                },
                error: function(xhr) {
                    let err = xhr.responseJSON?.errors ?? "Terjadi kesalahan";
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: err
                    });
                }
            });
        });
    });
</script>
@endsection

