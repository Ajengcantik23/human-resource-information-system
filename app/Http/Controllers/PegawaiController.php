<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\GajiPegawai;
use App\Services\SalaryService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    /**
     * Tampilkan list pegawai + search
     */
    public function index(Request $request)
    {
        // Auto-check for salary increases whenever the list is accessed
        SalaryService::checkAndApplyIncreases();

        $search = $request->search;
        $per_page = $request->per_page ?? 10; // default 10

        $pegawai = Pegawai::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('unit_kerja', 'like', "%{$search}%");
            });
        })
            ->orderBy('nama', 'asc')
            ->paginate($per_page)
            ->withQueryString(); // 🔥 penting

        return view('pegawai-2.index', compact('pegawai', 'search', 'per_page'));
    }


    /**
     * Form tambah pegawai
     */
    public function create()
    {
        return view('pegawai-2.create');
    }

    /**
     * Simpan data pegawai
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:pegawai,nip',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'pangkat' => 'required|string|max:100',
            'golongan' => 'required|string|max:50',
            'jabatan' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
            // fields not in pegawai table but needed for salary info
            'tmt_gaji' => 'required|date',
            'gaji_pokok' => 'required|numeric',
        ]);

        // Create Pegawai
        $pegawai = Pegawai::create([
            'nama' => $validated['nama'],
            'nip' => $validated['nip'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'pangkat' => $validated['pangkat'],
            'golongan' => $validated['golongan'],
            'jabatan' => $validated['jabatan'],
            'unit_kerja' => $validated['unit_kerja'],
        ]);
        
        // Calculate next salary increase date (2 years from TMT)
        // Refactor: We now use tanggal_kenaikan_gaji as "Last Increase Date"
        $tmt = Carbon::parse($validated['tmt_gaji']);
        //$nextIncrease = $tmt->copy()->addYears(2);

        // Create GajiPegawai
        GajiPegawai::create([
            'pegawai_id' => $pegawai->id,
            'gaji_sekarang' => $validated['gaji_pokok'],
            'tanggal_kenaikan_gaji' => $tmt,
        ]);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil disimpan');
    }

    /**
     * Form edit pegawai
     */
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai-2.edit', compact('pegawai'));
    }

    /**
     * Update data pegawai
     */
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:pegawai,nip,' . $pegawai->id,
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'pangkat' => 'required|string|max:100',
            'golongan' => 'required|string|max:50',
            'jabatan' => 'required|string|max:100',
            'unit_kerja' => 'required|string|max:100',
        ]);

        $pegawai->update($validated);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui');
    }

    /**
     * Hapus data pegawai
     */
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus');
    }
}
