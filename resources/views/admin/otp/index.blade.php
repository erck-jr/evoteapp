@extends('layouts.app')

@section('title', 'Manajemen OTP Siswa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <strong class="fs-5"><i class="fa-solid fa-key me-2"></i>Data Rincian & Token OTP Siswa</strong>
                <div class="d-flex gap-2 no-print">
                    <!-- Form Generate All OTP -->
                    <form action="{{ route('admin.otp.generateAll') }}" method="POST" id="form-generate-all">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold" id="btn-generate-all">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Generate Semua OTP
                        </button>
                    </form>
                    
                    <!-- Link Cetak Kartu Akun -->
                    <a href="{{ route('admin.otp.print') }}" target="_blank" class="btn btn-info btn-sm text-white fw-bold">
                        <i class="fa-solid fa-print me-1"></i> Cetak Kartu Login
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover datatable w-100">
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status Memilih</th>
                            <th>Token OTP</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allSiswaWithVotes as $siswa)
                            <tr id="row-{{ $siswa->id }}">
                                <td>{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelas->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $siswa->sudah_memilih ? 'success' : 'danger' }} px-2 py-1 fs-6">
                                        {{ $siswa->status }}
                                    </span>
                                </td>
                                <td>
                                    @if(!$siswa->sudah_memilih)
                                        <span class="badge bg-{{ $siswa->otp_code ? 'info' : 'warning' }} text-white fs-5 otp_code px-3 py-1">
                                            {{ $siswa->otp_code ? $siswa->otp_code : 'Belum Ada' }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary px-2 py-1 fs-6">Sudah Memilih</span>
                                    @endif
                                </td>
                                <td class="no-print">
                                    @if(!$siswa->sudah_memilih)
                                        <button class="btn btn-outline-success btn-sm generate-otp fw-bold"
                                                data-id="{{ $siswa->id }}"
                                                data-nisn="{{ $siswa->nisn }}">
                                            <i class="fa-solid fa-arrows-rotate me-1"></i> Generate OTP
                                        </button>
                                    @else
                                        <button class="btn btn-light btn-sm text-muted disabled fw-bold" disabled>
                                            <i class="fa-solid fa-check me-1"></i> Selesai
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('custom-js')
<script>
    $(document).ready(function () {
        // Handle konfirmasi untuk Generate Semua OTP
        $("#btn-generate-all").on("click", function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda Yakin?',
                text: "Sistem akan meng-generate OTP baru secara otomatis untuk seluruh siswa yang BELUM memilih dan BELUM memiliki OTP aktif. Siswa yang sudah mempunyai OTP aktif atau sudah memilih tidak akan terpengaruh.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Generate Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Harap tunggu sementara sistem membuat OTP siswa.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    $("#form-generate-all").submit();
                }
            });
        });

        // AJAX untuk generate OTP masing-masing siswa secara manual
        $(".generate-otp").on("click", function(e) {
            e.preventDefault();

            let nisn = $(this).data("nisn");
            let id   = $(this).data("id");
            let row  = $("#row-" + id);
            let button = $(this);

            button.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Loading...');

            $.ajax({
                url: "{{ url('admin/otp') }}/" + nisn,
                method: "GET",
                dataType: "json",
                success: function(response) {
                    // Update tampilan OTP di row tabel
                    let otpSpan = row.find(".otp_code");
                    otpSpan.text(response.otp);
                    otpSpan.removeClass('bg-warning').addClass('bg-info');

                    button.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate me-1"></i> Generate OTP');

                    Swal.fire({
                        icon: 'success',
                        title: 'OTP Berhasil Dibuat',
                        text: 'Token OTP untuk siswa ' + row.find('td:nth-child(2)').text() + ' adalah: ' + response.otp,
                        confirmButtonColor: '#0d6efd'
                    });
                },
                error: function(xhr) {
                    button.prop('disabled', false).html('<i class="fa-solid fa-arrows-rotate me-1"></i> Generate OTP');
                    let err = xhr.responseJSON?.errors ?? "Gagal membuat OTP.";
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: err,
                        confirmButtonColor: '#dc3545'
                    });
                }
            });
        });
    });
</script>
@endsection
