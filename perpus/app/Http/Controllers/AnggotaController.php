<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $anggotas = Anggota::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('no_hp', 'like', "%{$search}%");
        })->paginate(10);

        return view('anggota.index', compact('anggotas', 'search'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'required|email|unique:anggotas,email',
        ]);

        Anggota::create($validated);

        return redirect()->route('anggota.index')
                         ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggotum) // parameter otomatis dari route model binding
    {
        return view('anggota.edit', compact('anggotum'));
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp'  => 'required|string|max:20',
            'email'  => 'required|email|unique:anggotas,email,' . $anggotum->id,
        ]);

        $anggotum->update($validated);

        return redirect()->route('anggota.index')
                         ->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        $anggotum->delete();

        return redirect()->route('anggota.index')
                         ->with('success', 'Anggota berhasil dihapus.');
    }
}