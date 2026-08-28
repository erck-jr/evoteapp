<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Vote;
use App\Models\Siswa;
use App\Models\Paslon;
use App\Models\Period;
use App\Models\BeritaAcara;
use App\Models\DataSekolah;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\Settings;
use App\Http\Controllers\Controller;
use PhpOffice\PhpWord\TemplateProcessor;

class BeritaAcaraController extends Controller
{
    public function index()
    {
        $beritaAcara = BeritaAcara::first();
        return view('admin.ba.index', compact('beritaAcara'));
    }

    public function update(Request $request)
    {
       $data =  $request->validate([
            'nomor' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'nama_ttd' => 'required|string|max:255',
            'jabatan_ttd' => 'required|string|max:255',
            'nip_ttd' => 'required|string|max:255',
            'tempat_pemilihan' => 'required|string|max:255',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        ]);

        $beritaAcara = BeritaAcara::first();
        $beritaAcara->update($data);
        return redirect()->route('admin.ba.index')->with('success', 'Berita Acara Berhasil disimpan');
    }

    public function uploadTemplate(Request $request)
    {
        $beritaAcara = BeritaAcara::first();
        $request->validate([
            'file' => 'required|file|mimes:docx'
        ]);

        $file = $request->file('file');

        if ($beritaAcara->template && file_exists(storage_path('app/public/template/'.$beritaAcara->template))) {
                unlink(storage_path('app/public/template/'.$beritaAcara->template));
        }
        $filename = 'template_ba_evote.'.$file->getClientOriginalExtension();
        $file->storeAs('template', $filename, 'public');
        return redirect()->back()->with('success','File template berhasil diupload');
    }

    public function downloadWord($id)
    {
        $ba = BeritaAcara::findOrFail($id);

        // Ambil data sekolah
        $kota = DataSekolah::getDataSekolah('kota');
        $namaSekolah = DataSekolah::getDataSekolah('nama_sekolah');
        $npsn = DataSekolah::getDataSekolah('npsn');
        $alamat = DataSekolah::getDataSekolah('alamat');
        $kepsek = DataSekolah::getDataSekolah('nama_kepsek');
        $nipKepsek = DataSekolah::getDataSekolah('nip_kepsek');

        // Ambil periode dari paslon aktif
        $period = Period::where('is_active', true)->first();

        // Hitung data voting
        $totalSiswa = Siswa::count();
        $totalVotes = Vote::where('id_period', $period->id)->count();
        $totalVotesNull = $totalSiswa - $totalVotes;

        // Ambil paslon + hasil suara
        $paslonList = Paslon::with(['ketua', 'wakil'])
            ->where('periode_paslon', $period->id)
            ->get();

        $data = [];
        foreach ($paslonList as $p) {
            $data[] = [
                'no_urut' => $p->no_urut,
                'nama_paslon' => Str::upper($p->ketua->nama . ' dan ' . $p->wakil->nama),
                'jumlah_suara' => $p->votes()->count(),
                'gambar_paslon' => $p->gambar_paslon,
            ];
        }

        // ✅ Set temp dir custom
        $tempDir = storage_path('app/phpword-temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }
        Settings::setTempDir($tempDir);        // Load template
        $templateFile = $ba->template;
        $templatePath = storage_path('app/public/template/' . $templateFile);
        if (!$templateFile || !file_exists($templatePath)) {
            $templatePath = storage_path('app/public/template/contoh_template_ba_evote.docx');
        }
        $templateProcessor = new TemplateProcessor($templatePath);



        // Tanggal
        $tanggal = Carbon::parse($ba->tanggal);
        $hari = $tanggal->translatedFormat('l');
        $bulan = $tanggal->translatedFormat('F');
        $tahun = $tanggal->year;
        $tanggal_ttd = $tanggal->translatedFormat('d F Y');

        $waktu_mulai = Carbon::parse($ba->waktu_mulai)->format('H:i');
        $waktu_selesai = Carbon::parse($ba->waktu_selesai)->format('H:i');

        // Replace placeholder

        $templateProcessor->setValues([
            'kota' => Str::upper($kota), // bisa ambil dari config/database lain
            'nama_sekolah' => Str::upper($namaSekolah),
            'npsn' => $npsn,
            'alamat' => $alamat,
            'periode' => $period->tapel,
            'nomor_ba' => $ba->nomor,
            'hari_ba' => $hari,
            'tanggal_ba' => $tanggal->day,
            'bulan_ba' => $bulan,
            'tahun_ba' => $tahun,
            'tempat_pemilihan' => $ba->tempat_pemilihan,
            'waktu_mulai' => $waktu_mulai,
            'waktu_selesai' => $waktu_selesai,
            'total_siswa' => $totalSiswa,
            'total_siswa_votes' => $totalVotes,
            'total_siswa_votes_null' => $totalVotesNull,
            'tanggal_ttd' => $tanggal_ttd,
            'jabatan_ttd' => $ba->jabatan_ttd,
            'nama_kepsek' => $kepsek,
            'nama_ttd' => $ba->nama_ttd,
            'nip_kepsek' => $nipKepsek,
            'nip_ttd' => $ba->nip_ttd,
        ]);

        $logoFile = DataSekolah::getDataSekolah('logo_sekolah');
        $logoPath = storage_path('app/public/images/logo/' . $logoFile);

        if ($logoFile && file_exists($logoPath)) {
            $templateProcessor->setImageValue('logo_sekolah', [
                'path'   => $logoPath,
                'width'  => 80,
                'height' => 80,
                'ratio'  => true,
            ]);
        } else {
            // fallback: kosongkan placeholder
            $templateProcessor->setValue('logo_sekolah', 'logo tidak ditemukan');
        }

        try {
            $variables = $templateProcessor->getVariables();

            // Clone Table 1 if present
            if (in_array('no_urut', $variables)) {
                $templateProcessor->cloneRow('no_urut', count($data));
            }

            // Clone Table 2 if present
            $variables = $templateProcessor->getVariables();
            if (in_array('no_urut', $variables)) {
                $templateProcessor->cloneRow('no_urut', count($data));
            }

            // Set all values in a unified loop
            foreach ($data as $index => $row) {
                $i = $index + 1;
                $templateProcessor->setValue("no_urut#{$i}", $row['no_urut']);
                $templateProcessor->setValue("nama_paslon#{$i}", $row['nama_paslon']);
                $templateProcessor->setValue("jumlah_suara#{$i}", $row['jumlah_suara']);
                
                $paslonFotoFile = $row['gambar_paslon'];
                $fotoPath = storage_path('app/public/images/paslon/' . $paslonFotoFile);
        
                if ($paslonFotoFile && file_exists($fotoPath)) {
                    $templateProcessor->setImageValue("foto_paslon#{$i}", [
                        'path'   => $fotoPath,
                        'width'  => 150,
                        'height' => 150,
                        'ratio'  => true,
                    ]);
                } else {
                    $templateProcessor->setValue("foto_paslon#{$i}", 'tidak ada Foto');
                }
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }


        // Simpan file hasil generate
        $fileName = 'berita_acara_'.$ba->id.'.docx';
        $savePath = storage_path("app/public/{$fileName}");
        $templateProcessor->saveAs($savePath);

        return response()->download($savePath)->deleteFileAfterSend(true);
    }
}
