<?php

namespace App\Http\Controllers;

use App\Models\Jemaat;
use App\Models\Keuangan;
use App\Models\JadwalIbadah;
use App\Models\Inventaris;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJemaat = Jemaat::count();
        $totalMasuk = Keuangan::where('jenis', 'masuk')->where('status', 'aktif')->sum('jumlah');
        $totalKeluar = Keuangan::where('jenis', 'keluar')->where('status', 'aktif')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;
        $jadwalTerdekat = JadwalIbadah::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->take(5)
            ->get();
        $totalInventaris = Inventaris::count();

        return view('beranda.index', compact('totalJemaat', 'totalMasuk', 'totalKeluar', 'saldo', 'jadwalTerdekat', 'totalInventaris'));
    }
}