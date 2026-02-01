<?php

namespace App\Http\Controllers;

use App\Models\KenaikanGaji;
use Illuminate\Http\Request;

class KenaikanGajiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kenaikanGaji = KenaikanGaji::orderBy('created_at', 'desc')->get();
        return view('kenaikan-gaji.index', compact('kenaikanGaji'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jumlah_kenaikan' => 'required',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        if ($request->status == 'aktif') {
            KenaikanGaji::where('status', 'aktif')->update(['status' => 'tidak aktif']);
        }

        KenaikanGaji::create($request->all());

        return redirect()->route('kenaikan-gaji.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KenaikanGaji $kenaikanGaji)
    {
        $request->validate([
            'jumlah_kenaikan' => 'required',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        if ($request->status == 'aktif') {
            // Update other records to inactive, excluding the current one (though logic-wise it doesn't matter much if we blindly update others)
            KenaikanGaji::where('id', '!=', $kenaikanGaji->id)->update(['status' => 'tidak aktif']);
        }

        $kenaikanGaji->update($request->all());

        return redirect()->route('kenaikan-gaji.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KenaikanGaji $kenaikanGaji)
    {
        $kenaikanGaji->delete();
        return redirect()->route('kenaikan-gaji.index')->with('success', 'Data berhasil dihapus');
    }
}
