<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allKelas = Kelas::all();
        return view('admin.kelas.index', compact('allKelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = [
            'tingkat' => 'required|string|max:255',
            'nama'    => 'required|unique:kelas,nama' . ($request->id ? ',' . $request->id . ',id' : ''),
        ];

        $data = $request->validate($validator);

        $message = $request->has('id') ? 'Kelas Berhasil Diperbaharui' : 'Kelas Berhasil Dibuat';

        Kelas::updateOrCreate(['id' => $request->id],$data);
        return redirect()->route('admin.kelas.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        if(!$kelas){
            return redirect()->back()->with('error', 'Kelas Tidak ditemukan');
        }
        $kelas->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas Berhasil dihapus');

    }
}
