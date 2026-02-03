<?php

namespace App\Http\Controllers;

use App\Models\GajiPegawai;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use App\Services\SalaryService;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $pegawai = Pegawai::doesntHave('gajiPegawai')->orderBy('nama')->get();
        return view('gaji-pegawai.create', compact('pegawai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GajiPegawai $gajiPegawai)
    {
        $pegawai = Pegawai::orderBy('nama')->get();
        return view('gaji-pegawai.edit', compact('gajiPegawai', 'pegawai'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id|unique:gaji_pegawai,pegawai_id',
            'gaji_sekarang' => 'required|numeric|min:0',
            'jumlah_kenaikan' => 'required|numeric|min:0',
            'tanggal_kenaikan_gaji' => 'required|date',
        ]);

        GajiPegawai::create($request->all());

        return redirect()->route('gaji-pegawai.index')
            ->with('success', 'Data gaji pegawai berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GajiPegawai $gajiPegawai)
    {
        $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id|unique:gaji_pegawai,pegawai_id,' . $gajiPegawai->id,
            'gaji_sekarang' => 'required|numeric|min:0',
            'jumlah_kenaikan' => 'required|numeric|min:0',
            'tanggal_kenaikan_gaji' => 'required|date',
        ]);

        $gajiPegawai->update($request->all());

        return redirect()->route('gaji-pegawai.index')
            ->with('success', 'Data gaji pegawai berhasil diperbarui');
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

    /**
     * Print PDF for the specified resource.
     */
    public function print(Request $request, $id)
    {
        $gajiPegawai = GajiPegawai::with('pegawai')->findOrFail($id);
        
        $data = [
            'gajiPegawai' => $gajiPegawai,
            'nomor_surat' => $request->nomor_surat ?? '....',
            'nomor_sk' => $request->nomor_sk ?? '....',
            'tanggal_sk' => $request->tanggal_sk,
            'masa_kerja_tahun' => $request->masa_kerja_tahun ?? '-',
            'tanggal_gaji_baru' => $request->tanggal_gaji_baru,
            'dasar_peraturan' => $request->dasar_peraturan 
        ];

        $pdf = Pdf::loadView('gaji-pegawai.print', $data);
        
        // Define paper size and orientation if needed
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Surat_Kenaikan_Gaji_' . $gajiPegawai->pegawai->nip . '.pdf');
    }
}
