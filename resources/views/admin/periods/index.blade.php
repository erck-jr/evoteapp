@extends('layouts.app')

@section('title', 'Manajemen Periode')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Tambah Periode</strong>
                <button class="btn btn-sm btn-outline text-white" type="button" data-bs-toggle="collapse" data-bs-target="#formTambah" aria-expanded="true">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div class="collapse" id="formTambah">
                <div class="card-body">
                    <form action="{{ route('admin.periods.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <label for="tapel" class="form-label">Nama Tahun Pemilihan</label>
                                <input type="text" name="tapel" class="form-control" required>
                                <div class="form-check form-switch mt-3">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" id="is_active" class="form-check-input" role="switch" name="is_active" value="1">
                                    <label for="is_active" class="form-check-label">Aktifkan Periode Ini</label>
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
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <strong>Data Periode</strong>
            </div>
            <div class="card-body">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>Tahun Pelajaran</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periods as $period)
                            <tr>
                                <td>{{ $period->tapel }}</td>
                                <td><span class="badge {{ $period->is_active == true ? 'bg-success' : 'bg-secondary' }}">{{ $period->is_active == true ? 'Aktif' : 'Non-Aktif' }}</span></td>
                                <td>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $period->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.periods.destroy', $period->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal{{ $period->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $period->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.periods.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Periode</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="{{ $period->id }}">
                                                <div class="mb-3">
                                                    <label for="tapel" class="form-label">Tahun Pelajaran</label>
                                                    <input type="text" name="tapel" class="form-control" value="{{ $period->tapel }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input type="hidden" name="is_active" value="0">
                                                        <input type="checkbox" id="is_active" class="form-check-input" role="switch" name="is_active"
                                                                value="{{ $period->is_active == true ? 1:0 }}"
                                                                {{ $period->is_active == true ? 'checked': '' }}>
                                                        <label for="is_active" class="form-check-label">Aktifkan Periode Ini</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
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

        $('.btn-outline').on('click', function () {
            const icon = $(this).find('i');
            if (icon.hasClass('fa-minus')) {
                icon.removeClass('fa-minus').addClass('fa-plus');
            } else {
                icon.removeClass('fa-plus').addClass('fa-minus');
            }
        });
        $('.delete-form').on('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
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
