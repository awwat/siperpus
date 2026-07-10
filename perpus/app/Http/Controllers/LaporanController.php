<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\PeminjamanExport;

class LaporanController extends Controller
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

        return view('laporan.index', compact('peminjamans', 'search'));
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $peminjamans = Peminjaman::with(['anggota', 'buku'])
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('peminjamans'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman.pdf');
    }

    // Export Excel (OpenSpout)
    public function exportExcel()
    {
        return (new PeminjamanExport)->download();
    }
}