<?php

namespace App\Http\Controllers;

use App\Models\Jemaat;
use Illuminate\Http\Request;

class JemaatController extends Controller
{
    public function index()
    {
        $jemaat = Jemaat::paginate(10);
        return view('data_jemaat.index', compact('jemaat'));
    }

    public function create()
    {
        return view('data_jemaat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:jemaat,nik',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:255',
            'status_baptis' => 'required|in:sudah,belum',
            'tanggal_baptis' => 'nullable|date',
            'status_sidi' => 'required|in:sudah,belum',
            'pekerjaan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-jemaat', 'public');
        }

        Jemaat::create($validated);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil ditambahkan.');
    }

    public function edit(Jemaat $jemaat)
    {
        return view('data_jemaat.edit', compact('jemaat'));
    }

    public function update(Request $request, Jemaat $jemaat)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:jemaat,nik,' . $jemaat->id,
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:255',
            'status_baptis' => 'required|in:sudah,belum',
            'tanggal_baptis' => 'nullable|date',
            'status_sidi' => 'required|in:sudah,belum',
            'pekerjaan' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-jemaat', 'public');
        }

        $jemaat->update($validated);

        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil diperbarui.');
    }

    public function destroy(Jemaat $jemaat)
    {
        $jemaat->delete();
        return redirect()->route('jemaat.index')->with('success', 'Data jemaat berhasil dihapus.');
    }
}