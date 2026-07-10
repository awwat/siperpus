<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $peminjamans = Peminjaman::with(['anggota', 'buku'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('anggota', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })->orWhereHas('buku', function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%");
                });
            })
            ->orderBy('tgl_pinjam', 'desc')
            ->paginate(10);

        return view('peminjaman.index', compact('peminjamans', 'search'));
    }

    public function create()
    {
        $anggotas = Anggota::orderBy('nama')->get();
        $bukus = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('peminjaman.create', compact('anggotas', 'bukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id'  => 'required|exists:anggotas,id',
            'buku_id'     => 'required|exists:bukus,id',
            'tgl_pinjam'  => 'required|date',
        ]);

        // Cek stok buku
        $buku = Buku::findOrFail($validated['buku_id']);
        if ($buku->stok < 1) {
            return back()->withErrors(['buku_id' => 'Stok buku habis.'])->withInput();
        }

        DB::transaction(function () use ($validated, $buku) {
            // Kurangi stok
            $buku->decrement('stok');

            // Buat peminjaman
            Peminjaman::create([
                'anggota_id' => $validated['anggota_id'],
                'buku_id'    => $validated['buku_id'],
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'status'     => 'Dipinjam',
            ]);
        });

        return redirect()->route('peminjaman.index')
                         ->with('success', 'Peminjaman berhasil dicatat. Stok buku berkurang.');
    }

    // Tampilkan form pengembalian
    public function kembalikan(Peminjaman $peminjaman)
    {
        // Hanya bisa mengembalikan yang statusnya Dipinjam
        if ($peminjaman->status !== 'Dipinjam') {
            return redirect()->route('peminjaman.index')
                            ->with('error', 'Buku ini sudah dikembalikan.');
        }

        return view('peminjaman.kembalikan', compact('peminjaman'));
    }

    // Proses pengembalian
    public function prosesKembalikan(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'Dipinjam') {
            return redirect()->route('peminjaman.index')
                            ->with('error', 'Buku ini sudah dikembalikan.');
        }

        $request->validate([
            'tgl_kembali' => 'required|date',
        ]);

        DB::transaction(function () use ($peminjaman, $request) {
            // Update peminjaman
            $peminjaman->update([
                'tgl_kembali' => $request->tgl_kembali,
                'status'      => 'Dikembalikan',
            ]);

            // Kembalikan stok buku
            $peminjaman->buku->increment('stok');
        });

        return redirect()->route('peminjaman.index')
                        ->with('success', 'Buku berhasil dikembalikan. Stok bertambah.');
    }

    // Method lain (edit, update, destroy) akan diimplementasikan di Step 7
}