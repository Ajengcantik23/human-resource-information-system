<?php

namespace App\Http\Controllers;

use App\Models\GajiPegawai;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use App\Services\SalaryService;

class GajiPegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Trigger check logic before showing
        SalaryService::checkAndApplyIncreases();

        $search = $request->search;
        $per_page = $request->per_page ?? 10;

        $gajiPegawai = GajiPegawai::with('pegawai')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('pegawai', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal_kenaikan_gaji', 'desc')
            ->paginate($per_page)
            ->withQueryString();

        return view('gaji-pegawai.index', compact('gajiPegawai', 'search', 'per_page'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Only show employees that don't have a salary record yet
        // OR we can just show all and let the validation handle it, 
        // but filtering is better UX to prevent duplicates.
        $pegawai = Pegawai::doesntHave('gajiPegawai')->orderBy('nama')->get();
        return view('gaji-pegawai.create', compact('pegawai'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id|unique:gaji_pegawai,pegawai_id',
            'gaji_sekarang' => 'required|numeric|min:0',
            'tanggal_kenaikan_gaji' => 'required|date',
        ]);

        GajiPegawai::create($request->all());

        return redirect()->route('gaji-pegawai.index')
            ->with('success', 'Data gaji pegawai berhasil ditambahkan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GajiPegawai $gajiPegawai)
    {
        $gajiPegawai->delete();
        return redirect()->route('gaji-pegawai.index')
            ->with('success', 'Data gaji pegawai berhasil dihapus');
    }
}
