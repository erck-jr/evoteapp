<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Exception;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allSiswa = Siswa::all();
        $allKelas = Kelas::all();
        return view('admin.siswa.index', compact('allSiswa', 'allKelas'));
    }

    public function store(Request $request)
    {
        $validator = [
            'nisn' => 'required|unique:siswa,nisn' . ($request->id ? ',' . $request->id . ',id' : ''),
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'id_kelas' => 'required|exists:kelas,id',
        ];

        $data = $request->validate($validator);

        $message = $request->has('id') ? 'Siswa Berhasil Diperbaharui' : 'Siswa Berhasil Dibuat';

        Siswa::updateOrCreate(['id' => $request->id],$data);
        return redirect()->route('admin.siswa.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        try {
            $siswa->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
        return redirect()->route('admin.siswa.index')->with('success', 'Siswa Berhasil dihapus');
    }

    public function importBulkSiswa(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xls,xlsx',
        ]);

        $file = $request->file('file');

        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $errors = [];
        $dataToInsert = [];

        // Anggap baris pertama header
        foreach ($rows as $index => $row) {
            if ($index == 1) continue;

            $nisn     = trim($row['A'] ?? '');
            $nama     = trim($row['B'] ?? '');
            $jenis    = trim($row['C'] ?? '');
            $id_kelas = trim($row['D'] ?? '');

            $rowErrors = [];

            // Validasi
            if (empty($nisn)) {
                $rowErrors['nisn'] = 'NISN kosong';
            } elseif (Siswa::where('nisn', $nisn)->exists()) {
                $rowErrors['nisn'] = 'NISN sudah ada';
            }

            if (empty($nama)) {
                $rowErrors['nama'] = 'Nama kosong';
            }

            if (!in_array(strtoupper($jenis), ['L', 'P'])) {
                $rowErrors['jenis_kelamin'] = 'Jenis kelamin harus L atau P';
            }

            if (empty($id_kelas)) {
                $rowErrors['id_kelas'] = 'ID Kelas kosong';
            } elseif (!Kelas::where('id', $id_kelas)->exists()) {
                $rowErrors['id_kelas'] = "ID Kelas $id_kelas tidak valid";
            }

            if (!empty($rowErrors)) {
                $errors[$index] = $rowErrors;
            } else {
                $dataToInsert[] = [
                    'nisn' => $nisn,
                    'nama' => $nama,
                    'jenis_kelamin' => strtoupper($jenis),
                    'id_kelas' => $id_kelas,
                    'has_voted' => false,
                ];
            }
        }

        // Kalau ada error, jangan simpan → kembalikan error detail
        if (!empty($errors)) {
            $flatErrors = [];
            foreach ($errors as $row => $cols) {
                foreach ($cols as $col => $msg) {
                    $flatErrors[] = "Baris {$row}, Kolom {$col}: {$msg}";
                }
            }
            return back()->withErrors($flatErrors);
        }

        // Simpan atomic
        try {
            DB::transaction(function () use ($dataToInsert) {
                foreach ($dataToInsert as $siswa) {
                    Siswa::create($siswa);
                }
            });

            return back()->with('success', 'Import siswa berhasil');
        } catch (\Exception $e) {
            return back()->withErrors([
                'import' => 'Gagal import: ' . $e->getMessage(),
            ]);
        }
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Ambil data kelas
        $kelasList = \App\Models\Kelas::pluck('id')->toArray();
        $kelasString = implode(',', $kelasList); // contoh: "1,2,3"

        // Header
        $sheet->setCellValue('A1', 'NISN');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Jenis Kelamin');
        $sheet->setCellValue('D1', 'ID Kelas');

        // Tambah 1 baris contoh dummy
        $sheet->setCellValue('A2', '12345678');
        $sheet->setCellValue('B2', 'Budi Santoso');
        $sheet->setCellValue('C2', 'L');
        $sheet->setCellValue('D2', $kelasList[0] ?? '1');

        // Validasi dropdown Jenis Kelamin (kolom C)
        for ($row = 2; $row <= 100; $row++) {
            $validation = $sheet->getCell("C{$row}")->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"L,P"');
            $sheet->getCell("C{$row}")->setDataValidation($validation);
        }

        // Validasi dropdown ID Kelas (kolom D)
        for ($row = 2; $row <= 100; $row++) {
            $validation = $sheet->getCell("D{$row}")->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_STOP);
            $validation->setAllowBlank(false);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"' . $kelasString . '"');
            $sheet->getCell("D{$row}")->setDataValidation($validation);
        }

        // Styling header
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);

        // Simpan file ke storage/app sementara
        $fileName = 'template_import_siswa.xlsx';
        $filePath = storage_path('app/' . $fileName);

        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }
}
