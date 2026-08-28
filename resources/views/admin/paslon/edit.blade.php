@extends('layouts.app')

@section('title', 'Edit Pasangan Calon')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Edit Pasangan Calon</strong>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.paslon.update', $paslon->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.paslon.form')
                    <div class="mt-3">
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
