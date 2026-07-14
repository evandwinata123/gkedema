<?php

namespace App\Http\Controllers;

use App\Models\Keuangan;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index()
    {
        $keuangan = Keuangan::where('status', 'aktif')->orderBy('created_at', 'desc')->paginate(10);
        $totalMasuk = Keuangan::where('jenis', 'masuk')->where('status', 'aktif')->sum('jumlah');
        $totalKeluar = Keuangan::where('jenis', 'keluar')->where('status', 'aktif')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;
        return view('keuangan.index', compact('keuangan', 'totalMasuk', 'totalKeluar', 'saldo'));
    }

    public function create()
    {
        return view('keuangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'aktif';

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')->store('bukti-keuangan', 'public');
        }

        Keuangan::create($validated);

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function edit(Keuangan $keuangan)
    {
        return view('keuangan.edit', compact('keuangan'));
    }

    public function update(Request $request, Keuangan $keuangan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')->store('bukti-keuangan', 'public');
        }

        $keuangan->update($validated);

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function batal(Request $request, Keuangan $keuangan)
    {
        $request->validate([
            'alasan_batal' => 'required|string|max:255',
        ]);

        $keuangan->update([
            'status' => 'dibatalkan',
            'alasan_batal' => $request->alasan_batal,
        ]);

        return redirect()->route('keuangan.index')->with('success', 'Transaksi dibatalkan.');
    }

    public function laporan(Request $request)
    {
        if ($request->has('dari') && $request->has('sampai')) {
            $request->validate([
                'dari' => 'required|date',
                'sampai' => 'required|date|after_or_equal:dari',
            ]);

            $transaksi = Keuangan::where('status', 'aktif')
                ->whereBetween('tanggal', [$request->dari, $request->sampai])
                ->orderBy('tanggal')
                ->get();

            $totalMasuk = $transaksi->where('jenis', 'masuk')->sum('jumlah');
            $totalKeluar = $transaksi->where('jenis', 'keluar')->sum('jumlah');
            $saldo = $totalMasuk - $totalKeluar;

            return view('keuangan.laporan', compact('transaksi', 'totalMasuk', 'totalKeluar', 'saldo', 'request'));
        }

        return view('keuangan.laporan');
    }
}