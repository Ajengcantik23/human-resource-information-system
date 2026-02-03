<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\GajiPegawai;
use App\Models\KenaikanGaji;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalPegawai = Pegawai::count();
        $totalGajiPegawai = GajiPegawai::count();
        $averageSalary = GajiPegawai::avg('gaji_sekarang') ?? 0;
        
        // Get recent employees
        $recentPegawai = Pegawai::orderBy('created_at', 'desc')->take(5)->get();
        
        // Get employees with upcoming salary increases (within next 6 months)
        $upcomingSalaryIncreases = GajiPegawai::with('pegawai')
            ->whereDate('tanggal_kenaikan_gaji', '<=', now()->addMonths(6))
            ->whereDate('tanggal_kenaikan_gaji', '>=', now()->subYears(2))
            ->orderBy('tanggal_kenaikan_gaji', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPegawai',
            'totalGajiPegawai',
            'averageSalary',
            'recentPegawai',
            'upcomingSalaryIncreases'
        ));
    }
}
