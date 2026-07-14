<?php

namespace App\Http\Controllers;

use App\Models\JadwalIbadah;
use Illuminate\Http\Request;

class JadwalIbadahController extends Controller
{
    public function index()
    {
        $jadwal = JadwalIbadah::orderBy('tanggal')->orderBy('waktu')->paginate(10);
        return view('jadwal_ibadah.index', compact('jadwal'));
    }

    public function create()
    {
        return view('jadwal_ibadah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis_ibadah' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'tempat' => 'required|string|max:255',
            'pengkhotbah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // Cek bentrok jadwal
        $bentrok = JadwalIbadah::where('tanggal', $validated['tanggal'])
            ->where('waktu', $validated['waktu'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('warning', 'Terdapat jadwal lain di tanggal dan jam yang sama. Silakan periksa kembali.');
        }

        $validated['user_id'] = auth()->id();
        JadwalIbadah::create($validated);

        return redirect()->route('jadwal-ibadah.index')->with('success', 'Jadwal ibadah berhasil ditambahkan.');
    }

    public function edit(JadwalIbadah $jadwalIbadah)
    {
        return view('jadwal_ibadah.edit', compact('jadwalIbadah'));
    }

    public function update(Request $request, JadwalIbadah $jadwalIbadah)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'jenis_ibadah' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'tempat' => 'required|string|max:255',
            'pengkhotbah' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $jadwalIbadah->update($validated);

        return redirect()->route('jadwal-ibadah.index')->with('success', 'Jadwal ibadah berhasil diperbarui.');
    }

    public function destroy(JadwalIbadah $jadwalIbadah)
    {
        $jadwalIbadah->delete();
        return redirect()->route('jadwal-ibadah.index')->with('success', 'Jadwal ibadah berhasil dihapus.');
    }

    public function publik()
    {
        $jadwal = JadwalIbadah::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();
        return view('jadwal_ibadah.publik', compact('jadwal'));
    }
}