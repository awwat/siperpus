<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BukuController extends Controller
{
    public function qrcode(Buku $buku)
    {
        // QR Code berisi teks info buku (atau bisa URL)
        $qr = QrCode::size(200)->generate("Buku: {$buku->judul} | Kode: {$buku->kode_buku}");
        return view('buku.qrcode', compact('buku', 'qr'));
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $bukus = Buku::when($search, function ($query, $search) {
            return $query->where('judul', 'like', "%{$search}%")
                         ->orWhere('penulis', 'like', "%{$search}%")
                         ->orWhere('kode_buku', 'like', "%{$search}%");
        })->paginate(10);

        return view('buku.index', compact('bukus', 'search'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku',
            'judul'      => 'required|string|max:255',
            'penulis'    => 'required|string|max:255',
            'penerbit'   => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'stok'       => 'required|integer|min:0',
            'cover_img'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle upload cover
        if ($request->hasFile('cover_img')) {
            $file = $request->file('cover_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            // Simpan ke storage/app/public/covers
            $file->storeAs('covers', $filename, 'public');
            $validated['cover_img'] = $filename;
        }

        Buku::create($validated);

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku,' . $buku->id,
            'judul'      => 'required|string|max:255',
            'penulis'    => 'required|string|max:255',
            'penerbit'   => 'required|string|max:255',
            'tahun'      => 'required|integer|min:1900|max:' . date('Y'),
            'stok'       => 'required|integer|min:0',
            'cover_img'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover_img')) {
            // Hapus cover lama jika ada
            if ($buku->cover_img) {
                Storage::disk('public')->delete('covers/' . $buku->cover_img);
            }
            $file = $request->file('cover_img');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('covers', $filename, 'public');
            $validated['cover_img'] = $filename;
        }

        $buku->update($validated);

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        // Hapus cover
        if ($buku->cover_img) {
            Storage::disk('public')->delete('covers/' . $buku->cover_img);
        }
        $buku->delete();

        return redirect()->route('buku.index')
                         ->with('success', 'Buku berhasil dihapus.');
    }
}