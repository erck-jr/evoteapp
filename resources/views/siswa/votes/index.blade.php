@extends('layouts.app')

@section('title','Voting Siswa')

@section('content')
<h1 class="h3 mb-4 p1 text-center"><strong>Voting Ketua dan Wakil Ketua OSIS<br>Periode : {{ $periodeActive->tapel }}</strong></h1>
<form action="{{ route('siswa.votes.save') }}" method="POST" class="submit-form">
    @csrf
    <div class="row w-100 mx-auto">
        <div class="col-12">
            <div class="row w-100 d-flex justify-content-center align-item-center">
                @foreach ($allPaslon as $paslon)
                    <div class="col-auto">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <strong>Paslon No Urut : {{ $paslon->no_urut }}</strong>
                            </div>
                            <div class="card-body bg-white rounded-4 shadow-4">
                                <div class="mb-3 d-flex justify-content-center">
                                    <img src="{{ asset('storage/images/paslon/'.$paslon->gambar_paslon) }}" class="img-thumbnail" alt="Paslon {{ $paslon->no_urut }}" width="400px">
                                </div>
                                <div class="mb-3 d-flex justify-content-between mx-4">
                                    <div class="text-center text-nowrap">
                                        <span class="h4 fw-bold">{{ $paslon->ketua->nama }}</span>
                                        <p class="text-muted">Calon Ketua</p>
                                    </div>
                                    <div class="text-center text-nowrap">
                                        <span class="h4 fw-bold">{{ $paslon->wakil->nama }}</span>
                                        <p class="text-muted">Calon Wakil Ketua</p>
                                    </div>
                                </div>
                                <div class="mb-3 d-flex justify-content-center">
                                    <div class="form-check form-switch fs-1">
                                        <input class="form-check-input" type="radio" name="id_paslon" id="id_paslon_{{ $paslon->id }}" value="{{ $paslon->id }}" required>
                                        <label class="form-check-label" for="id_paslon_{{ $paslon->id }}">
                                            <i class="fas fa-circle-check text-dark"></i>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-12 mt-5 mb-4">
            <div class="card border-success shadow-lg rounded-4 mx-auto" style="max-width: 700px; border-width: 3px !important;">
                <div class="card-body p-4 p-md-5 text-center bg-light rounded-4">
                    <h3 class="mb-4 fw-bold text-dark">Tahap Akhir Konfirmasi</h3>
                    <div class="d-flex justify-content-center align-items-center mb-4">
                        <div class="form-check form-switch text-start">
                            <input class="form-check-input shadow-sm" type="checkbox" name="agree" id="agreCheck" required style="width: 4em; height: 2em; cursor: pointer; margin-top: 0;">
                            <label class="form-check-label fw-bold text-success ms-3 mt-1" for="agreCheck" style="font-size: 1.5rem; cursor: pointer;">
                                SAYA YAKIN DENGAN PILIHAN SAYA
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-secondary btn-lg px-5 py-3 fw-bold rounded-pill shadow" id="btnVote" disabled style="font-size: 1.5rem; transition: all 0.3s; width: 100%;">
                        <i class="fas fa-paper-plane me-2"></i> KIRIM VOTE SEKARANG !
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('custom-js')
<script>
    $(document).ready(function () {
        // Toggle state of vote button
        $('#agreCheck').on('change', function() {
            if ($(this).is(':checked')) {
                $('#btnVote').prop('disabled', false)
                           .removeClass('btn-secondary')
                           .addClass('btn-success');
            } else {
                $('#btnVote').prop('disabled', true)
                           .removeClass('btn-success')
                           .addClass('btn-secondary');
            }
        });

        // Trigger change on load to set initial state
        $('#agreCheck').trigger('change');

        $('.submit-form').on('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin dengan pilihan anda ?',
                text: "anda tidak bisa memilih lagi jika sudah disimpan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Vote!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endsection
