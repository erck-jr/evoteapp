<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\DataSekolah;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $dataSekolah = DataSekolah::first();
        return view('admin.settings.index', compact('dataSekolah'));
    }

    public function user()
    {
        $user = Auth::user();
        $show_hasil = getDataSekolah('show_hasil');
        return view('admin.users.index', compact('user','show_hasil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'npsn' => 'required|string|max:255',
            'nama_sekolah' => 'required|string|max:255',
            'nama_kepsek' => 'required|string|max:255',
            'nip_kepsek' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'logo_sekolah' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'kota' => 'required|string|max:255',
        ]);

        $dataSekolah = DataSekolah::first();
        if($request->has('logo_sekolah')){
            $logo = $request->file('logo_sekolah');
            Storage::disk('public')->putFileAs('/images/logo/',$logo,$dataSekolah->logo_sekolah);
            $data['logo_sekolah'] = $dataSekolah->logo_sekolah;
        }else{
            unset($data['logo_sekolah']);
        }
        $dataSekolah->update($data);

        return redirect()->route('admin.setting')->with('success', 'Data Sekolah berhasil Diperbaharui');
    }

    public function updateUser(Request $request)
    {
        // Pastikan user sudah login
        $user = User::findOrFail(Auth::id());
        
        // Definisikan rules validasi
        $rules = [
            'name' => 'required|string|max:255|unique:users,name,' . $user->id,
            'username' => 'required|email|max:255|unique:users,username,' . $user->id,
        ];

        // Tambahkan validasi password jika diisi
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        // Validasi data
        $validatedData = $request->validate($rules);

        // Hash password jika ada
        if ($request->filled('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }

        // Update user dan hasil
        $user->update($validatedData);
        

        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Profile berhasil diperbarui');
    }
    
    public function setPengumuman(Request $request)
    {
        $rules = [
            'show_hasil' => 'required|boolean',
        ];
        $validatedData = $request->validate($rules);

        $dataSekolah = DataSekolah::first();
        $showHasil = $validatedData['show_hasil'];
        $dataSekolah->update([
            'show_hasil' => $showHasil,
        ]);
        // Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui');
        
    }
}
