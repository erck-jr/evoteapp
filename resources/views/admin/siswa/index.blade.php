@extends('layouts.app')

@section('title', 'Manajemen Siswa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Tambah Siswa</strong>
                <button class="btn btn-sm btn-outline text-white" type="button" data-bs-toggle="collapse" data-bs-target="#formTambah" aria-expanded="true">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <div class="collapse" id="formTambah">
                <div class="card-body">
                    <form action="{{ route('admin.siswa.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nisn" class="form-label">NISN Siswa</label>
                                <input type="text" name="nisn" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama Siswa</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="id_kelas" class="form-label">Kelas</label>
                                <select name="id_kelas" class="form-select" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($allKelas as $kelas)
                                        <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
                                    @endforeach
                                </select>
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
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <strong>Data Siswa</strong>
                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#importSiswaModal">
                    <i class="fas fa-upload"></i> Import Xls Siswa
                </button>
            </div>
            <div class="card-body">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allSiswa as $siswa)
                            <tr id="row-{{ $siswa->id }}">
                                <td>{{ $siswa->nisn }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->jenis_kelamin=='L' ? 'Laki-Laki' : 'Perempuan' }}</td>
                                <td>{{ $siswa->kelas->nama }}</td>
                                <td>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $siswa->id }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>

                                    <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal{{ $siswa->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $siswa->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.siswa.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Siswa</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="id" value="{{ $siswa->id }}">
                                                <div class="mb-3">
                                                    <label for="nisn" class="form-label">NISN</label>
                                                    <input type="text" name="nisn" class="form-control" value="{{ $siswa->nisn }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label">Nama</label>
                                                    <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                                    <select name="jenis_kelamin" class="form-select">
                                                        <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                                        <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="id_kelas" class="form-label">Kelas</label>
                                                    <select name="id_kelas" class="form-select" required>
                                                        <option value="">Pilih Kelas</option>
                                                        @foreach ($allKelas as $kelas)
                                                            <option value="{{ $kelas->id }}" {{ $siswa->kelas->id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                                                        @endforeach
                                                    </select>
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
    <div class="modal fade" tabindex="-1" id="importSiswaModal" aria-labelledby="importSiswaModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{  route('admin.siswa.import') }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Import Siswa Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-primary" role="alert">
                            <span class="text-md">Download terlebih dahulu file template</span>
                            <a href="{{ route('admin.siswa.template') }}" class="btn btn-warning"><i class="fas fa-download me-2"></i>Download Template</a>
                            <a href="#" class="link text-decoration-none" data-bs-toggle="collapse" data-bs-target="#listKelas">Lihat Daftar ID Kelas</a>
                            <div class="form-group mt-3 collapse" id="listKelas">
                                <span class="text-md">Daftar Kode Kelas</span>
                                <ul class="list-group list-group-flush">
                                    <div class="row">
                                        @foreach ($allKelas as $kelas)
                                            <div class="col-md-6">
                                                <li class="list-group-item">ID : {{ $kelas->id }} - {{ $kelas->nama }}</li>
                                            </div>
                                        @endforeach
                                    </div>
                                </ul>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label for="file" class="form-label">Upload File Xls Siswa</label>
                            <input type="file" name="file" class="form-control" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i>Upload</button>
                    </div>
                </form>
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
