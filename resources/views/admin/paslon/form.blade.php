<div class="row">
    <div class="col-md-6 mb-3">
        <label for="id_siswa_ketua" class="form-label">Calon Ketua</label>
        <select name="id_siswa_ketua" class="form-control" required>
            <option value="">Pilih Calon Ketua</option>
            @foreach ($allSiswa as $id => $siswa )
                <option value="{{ $id }}"
                    {{ (isset($paslon) && $paslon->id_siswa_ketua == $id) ? 'selected' : '' }}>
                    {{ $siswa }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="id_siswa_wakil" class="form-label">Calon Wakil Ketua</label>
        <select name="id_siswa_wakil" class="form-control" required>
            <option value="">Pilih Calon Wakil Ketua</option>
            @foreach ($allSiswa as $id => $siswa )
                <option value="{{ $id }}"
                    {{ (isset($paslon) && $paslon->id_siswa_wakil == $id) ? 'selected' : '' }}>
                    {{ $siswa }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="gambar_paslon" class="form-label">Gambar Paslon</label>
        <input type="file" name="gambar_paslon" class="form-control" {{ isset($paslon) ? '' : 'required' }}>
        @if (isset($paslon) && $paslon->gambar_paslon)
                <div class="mt-2">
                    <img src="{{ asset('storage/images/paslon/'.$paslon->gambar_paslon) }}"
                            alt="Gambar Paslon"
                            width="120" class="img-thumbnail">
                </div>
                <span class="text-muted"><i>Biarkan Kosong jika tidak ingin merubah gambar</i></span>
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label for="id_kelas" class="form-label">Periode Calon</label>
        <input type="text" class="form-control" value="{{ $periodeAktif->tapel }}" disabled>
    </div>
    <div class="col-12 mb-3">
        <label for="id_kelas" class="form-label">Visi dan Misi</label>
        <textarea name="visi_misi" id="content" class="form-control">
            {!! isset($paslon) ? $paslon->visi_misi : old('visi_misi') !!}
        </textarea>
    </div>
</div>
