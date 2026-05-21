<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // 1. Data 4 Card Atas
        $totalKaryawan = Employee::count();
        $karyawanDigajiBulanIni = Salary::where('bulan', $currentMonth)->where('tahun', $currentYear)->count();
        $totalGajiBulanIni = Salary::where('bulan', $currentMonth)->where('tahun', $currentYear)->sum('gaji_bersih');
        $periodeAktif = Carbon::now()->translatedFormat('F Y');

        // 2. Data Tabel (5 Transaksi Terakhir)
        $recentSalaries = Salary::with('employee')
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->latest()
            ->take(5)
            ->get();

        // 3. Rasio Kelengkapan untuk Radial Chart (Completion Rate)
        $completionRate = $totalKaryawan > 0 ? round(($karyawanDigajiBulanIni / $totalKaryawan) * 100) : 0;

        // Mengirimkan variabel yang beneran dipakai saja ke view
        return view('dashboard', compact(
            'totalKaryawan', 
            'karyawanDigajiBulanIni', 
            'totalGajiBulanIni', 
            'periodeAktif',
            'recentSalaries', 
            'completionRate'
        ));
    }
}