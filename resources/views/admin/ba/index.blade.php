@extends('layouts.app')

@section('title', 'Berita Acara Hasil')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Berita Acara Hasil</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.ba.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <label for="nomor" class="form-label">Nomor BA</label>
                            <input type="text" name="nomor" class="form-control" value="{{ $beritaAcara->nomor }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="tanggal" class="form-label">Tanggal BA</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ \Carbon\Carbon::parse($beritaAcara->tanggal)->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="nama_ttd" class="form-label">Nama TTD</label>
                            <input type="text" name="nama_ttd" class="form-control" value="{{ $beritaAcara->nama_ttd }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="jabatan_ttd" class="form-label">Jabatan TTD</label>
                            <input type="text" name="jabatan_ttd" class="form-control" value="{{ $beritaAcara->jabatan_ttd }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="nip_ttd" class="form-label">NIP TTD</label>
                            <input type="text" name="nip_ttd" class="form-control" value="{{ $beritaAcara->nip_ttd }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="tempat_pemilihan" class="form-label">Tempat Pemilihan</label>
                            <input type="text" name="tempat_pemilihan" class="form-control" value="{{ $beritaAcara->tempat_pemilihan }}" required>
                        </div>
                        <div class="col-md-3 mt-3">
                            <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                            <input type="time" name="waktu_mulai" class="form-control" value="{{ \Carbon\Carbon::parse($beritaAcara->waktu_mulai)->format('H:i') }}" required>
                        </div>
                        <div class="col-md-3 mt-3">
                            <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                            <input type="time" name="waktu_selesai" class="form-control" value="{{ \Carbon\Carbon::parse($beritaAcara->waktu_selesai)->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="btn-group mt-3">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                        <a class="btn btn-success" href="{{ route('admin.ba.download',$beritaAcara->id) }}">Download BA</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <strong>File Template Berita Acara</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 alert alert-info">
                        <span class="fw-bold">Contoh File Template Berita Acara</span><br>
                        <a href="{{ asset('storage/template/contoh_template_ba_evote.docx') }}" class="btn btn-warning">Download</a>
                    </div>
                    <form action="{{ route('admin.ba.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12 form-group">
                            <label for="file" class="form-label">Upload Template BA</label>
                            <input type="file" class="form-control" name="file" required>
                            <button type="submit" class="btn btn-success mt-2">Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
