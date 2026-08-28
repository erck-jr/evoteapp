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
        <div class="col-12 d-flex justify-content-center">
            <div class="form-check form-switch my-auto me-3">
                <input class="form-check-input" type="checkbox" name="agree" id="agreCheck" required>
                <label class="form-check-label" for="agree">
                    saya yakin dengan pilihan saya.
                </label>
            </div>
            <button type="submit" class="btn btn-success"><i class="fas fa-circle-check"></i>Vote !</button>
        </div>
    </div>
</form>
@endsection

@section('custom-js')
<script>
    $(document).ready(function () {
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
