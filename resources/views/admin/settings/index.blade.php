@extends('layouts.app')

@section('title', 'Pengaturan Sekolah')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Pengaturan Data Sekolah</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.setting.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mt-3">
                            <label for="npsn" class="form-label">NPSN Sekolah</label>
                            <input type="text" name="npsn" class="form-control" value="{{ $dataSekolah->npsn }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control" value="{{ $dataSekolah->nama_sekolah }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="nama_kepsek" class="form-label">Kepala Sekolah</label>
                            <input type="text" name="nama_kepsek" class="form-control" value="{{ $dataSekolah->nama_kepsek }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="nip_kepsek" class="form-label">NIP Kepala Sekolah</label>
                            <input type="text" name="nip_kepsek" class="form-control" value="{{ $dataSekolah->nip_kepsek }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="{{ $dataSekolah->alamat }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="kota" class="form-label">Kota</label>
                            <input type="text" name="kota" class="form-control" value="{{ $dataSekolah->kota }}" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for="logo_sekolah" class="form-label">Logo Sekolah</label>
                            <input type="file" name="logo_sekolah" class="form-control">
                            <small class="text-muted"><i>Biarkan Kosong jika tidak ingin merubah logo</i></small>
                            <div class="img-fluid">
                                <img src="{{ asset('storage/images/logo/'.$dataSekolah->logo_sekolah) }}" class="img-thumbnail" width="150px">
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
