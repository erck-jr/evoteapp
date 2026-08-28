@extends('layouts.app')

@section('title', 'Manajemen Pasangan Calon')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <strong>Data Pasangan Calon</strong>
                <a href="{{ route('admin.paslon.create') }}" class="btn btn-light">Tambah Paslon</a>
            </div>
            <div class="card-body">
                <table class="table datatable">
                    <thead>
                        <tr>
                            <th>No Urut</th>
                            <th>Nama Paslon</th>
                            <th>Foto</th>
                            <th>Visi dan Misi</th>
                            <th>Periode Pemilihan</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allPaslon as $paslon)
                            <tr>
                                <td>{{ $paslon->no_urut }}</td>
                                <td>
                                    <p> Calon Ketua : <strong>{{ $paslon->ketua->nama }}</strong></p>
                                    <p> Calon Wakil : <strong>{{ $paslon->wakil->nama }}</strong></p>
                                </td>
                                <td>
                                    <img src="{{ asset('storage/images/paslon/'.$paslon->gambar_paslon) }}" class="img-thumbnail" alt="Paslon {{ $paslon->no_urut }}" width="200px">
                                </td>
                                <td>
                                    {!! $paslon->visi_misi !!}
                                </td>
                                <td>
                                    {{ $paslon->period->tapel }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.paslon.edit', $paslon->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.paslon.destroy', $paslon->id) }}" method="POST" class="delete-form d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="align-middle">
                                    <span class="badge bg-danger">Belum ada Data Pasangan Calon</span>
                                </td>
                            </tr>
                        @endforelse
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
