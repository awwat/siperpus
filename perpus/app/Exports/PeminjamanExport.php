<?php

namespace App\Exports;

use App\Models\Peminjaman;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer;

class PeminjamanExport
{
    public function download()
    {
        $peminjamans = Peminjaman::with('anggota', 'buku')
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $writer = new Writer();
        $filePath = tempnam(sys_get_temp_dir(), 'laporan') . '.xlsx';
        $writer->openToFile($filePath);

        // Header
        $writer->addRow(Row::fromValues([
            'No', 'Nama Anggota', 'Judul Buku', 'Tanggal Pinjam', 'Tanggal Kembali', 'Status'
        ]));

        // Data
        foreach ($peminjamans as $i => $pinjam) {
            $writer->addRow(Row::fromValues([
                $i + 1,
                $pinjam->anggota->nama,
                $pinjam->buku->judul,
                $pinjam->tgl_pinjam->format('d/m/Y'),
                $pinjam->tgl_kembali ? $pinjam->tgl_kembali->format('d/m/Y') : '-',
                $pinjam->status,
            ]));
        }

        $writer->close();

        return response()->download($filePath, 'laporan-peminjaman.xlsx')
                         ->deleteFileAfterSend(true);
    }
}