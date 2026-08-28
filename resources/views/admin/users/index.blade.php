@extends('layouts.app')

@section('title', 'Pengaturan User')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Pengaturan User</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.user.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Email</label>
                            <input type="email" name="username" class="form-control" value="{{ $user->username }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control">
                            <span class="text-muted"><i>Biarkan Kosong jika tidak ingin merubah password</i></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
         <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Pengaturan Pengumuman</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.user.pengumuman')}}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="show_hasil" value="0">
                                <input type="checkbox" id="show_hasil" class="form-check-input" role="switch" name="show_hasil" value="1" {{ $show_hasil ? 'checked' : '' }}>
                                <label for="show_hasil" class="form-check-label">Aktifkan Pengumuman Hasil</label>
                            </div>
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
