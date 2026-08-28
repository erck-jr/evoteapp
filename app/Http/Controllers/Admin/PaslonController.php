<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Siswa;
use App\Models\Paslon;
use App\Models\Period;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaslonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allPaslon = Paslon::all();
        return view ('admin.paslon.index', compact('allPaslon'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $periodeAktif = Period::where('is_active', true)->first();
        $allSiswa = Siswa::pluck('nama', 'id');
        return view('admin.paslon.create', compact('periodeAktif','allSiswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'id_siswa_ketua' => 'required|different:id_siswa_wakil|exists:siswa,id',
            'id_siswa_wakil' => 'required|exists:siswa,id',
            'gambar_paslon'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'visi_misi'      => 'nullable|string',
        ], [
            'id_siswa_ketua.different' => 'Calon ketua dan wakil tidak boleh sama.',
        ]);

        // Ambil periode aktif
        $periode = Period::where('is_active', true)->first();
        if (!$periode) {
            return redirect()->back()->with('error', 'Periode aktif tidak ditemukan.');
        }

        // Tentukan no urut (auto increment dari jumlah paslon)
        $noUrut = Paslon::max('no_urut') + 1;

        // Simpan file gambar
        $file = $request->file('gambar_paslon');
        $ext  = $file->getClientOriginalExtension();
        $fileName = 'paslon_' . $noUrut . '.' . $ext;

        // Simpan ke storage/app/public/images/paslon/
        $file->storeAs('images/paslon', $fileName,'public');

        // Simpan ke DB (hanya nama file)
        Paslon::create([
            'id_siswa_ketua' => $request->id_siswa_ketua,
            'id_siswa_wakil' => $request->id_siswa_wakil,
            'gambar_paslon'  => $fileName,
            'visi_misi'      => $request->visi_misi,
            'periode_paslon' => $periode->id,
            'no_urut'        => $noUrut,
        ]);

        return redirect()->route('admin.paslon.index')->with('success', 'Paslon berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $paslon = Paslon::findOrFail($id);
        $periodeAktif = Period::where('is_active', true)->first();
        $allSiswa = Siswa::pluck('nama', 'id');
        return view ('admin.paslon.edit', compact('paslon','allSiswa','periodeAktif'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi
       $data =  $request->validate([
            'id_siswa_ketua' => 'required|different:id_siswa_wakil|exists:siswa,id',
            'id_siswa_wakil' => 'required|exists:siswa,id',
            'gambar_paslon'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'visi_misi'      => 'nullable|string',
        ], [
            'id_siswa_ketua.different' => 'Calon ketua dan wakil tidak boleh sama.',
        ]);

        $paslon = Paslon::findOrFail($id);

        // cek apakah ada file gambar baru
        if ($request->hasFile('gambar_paslon')) {
            // hapus gambar lama
            if ($paslon->gambar_paslon && file_exists(storage_path('app/public/images/paslon/'.$paslon->gambar_paslon))) {
                unlink(storage_path('app/public/images/paslon/'.$paslon->gambar_paslon));
            }

            // simpan gambar baru
            $file = $request->file('gambar_paslon');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('images/paslon', $filename, 'public');

            $data['gambar_paslon'] = $filename;
        } else {
            // biarkan tetap pakai gambar lama
            unset($data['gambar_paslon']);
        }
        try {
            $paslon->update($data);
        } catch (Exception $e) {
            $message = Str::contains($e->getMessage(), 'id_siswa_ketua_unique') ?
                'Calon Ketua sudah ada pada calon lain' : 'Calon wakil Sudah ada pada calon lain';
            return redirect()->back()->with('error', $message);
        }
        return redirect()->route('admin.paslon.index')->with('success', 'Data paslon berhasil diperbarui');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $paslon = Paslon::findOrFail($id);
        
        // Delete image file from public storage if it exists
        if ($paslon->gambar_paslon) {
            $imagePath = 'images/paslon/' . $paslon->gambar_paslon;
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
        }

        $paslon->delete();
        return redirect()->route('admin.paslon.index')->with('success', 'Paslon berhasil Dihapus');
    }
}
