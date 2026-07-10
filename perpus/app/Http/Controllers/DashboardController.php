<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $totalTersedia = Buku::where('stok', '>', 0)->count();

        // Buku stok habis
        $bukuHabis = Buku::where('stok', 0)->get();

        // Data grafik peminjaman per bulan (6 bulan terakhir)
        $peminjamanPerBulan = Peminjaman::selectRaw('MONTH(tgl_pinjam) as bulan, COUNT(*) as total')
            ->where('tgl_pinjam', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        // Siapkan array untuk 6 bulan terakhir
        $labels = [];
        $dataGrafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $bulanNum = $date->month;
            $labels[] = $date->translatedFormat('M Y'); // misal "Mar 2025"
            $dataGrafik[] = $peminjamanPerBulan[$bulanNum] ?? 0;
        }

        return view('dashboard', compact(
            'totalBuku', 'totalAnggota', 'totalDipinjam', 'totalTersedia',
            'labels', 'dataGrafik', 'bukuHabis'
        ));
    }
}