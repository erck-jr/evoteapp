<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $periods = Period::all();
        return view('admin.periods.index', compact('periods'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = [
            'tapel' => 'required|string|max:255',
            'is_active'    => 'required|boolean',
        ];

        $data = $request->validate($validator);
        try {
            DB::transaction(function () use ($data, $request) {

                if ($data['is_active'] == true) {
                    Period::where('is_active', true)->update(['is_active' => false]);
                }

                Period::updateOrCreate(['id' => $request->id], $data);

                // Pastikan selalu ada minimal 1 periode aktif
                if (Period::where('is_active', true)->count() == 0) {
                    throw new Exception('Wajib ada minimal 1 periode aktif');
                }
            });

        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $message = $request->has('id')
            ? 'Periode Berhasil Diperbaharui'
            : 'Periode Berhasil Dibuat';

        return redirect()->route('admin.periods.index')->with('success', $message);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $period = Period::findOrFail($id);

        if(Period::count() == 1){
            return redirect()->back()->with('error', 'Wajib ada 1 periode aktif, tidak dapat dihapus');
        }

        if($period->is_active == true){
            $changePeriode = Period::where('is_active', false)
                                    ->latest('created_at')
                                    ->first();
            if($changePeriode){
                    $changePeriode->update(['is_active' => true]);
            }
        }

        $period->delete();
        return redirect()->route('admin.periods.index')->with('success', 'Periode Berhasil dihapus');

    }
}
