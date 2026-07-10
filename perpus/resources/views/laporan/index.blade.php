@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('page_title', 'Laporan Peminjaman')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <form action="{{ route('laporan.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-primary ms-2" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <div class="d-flex gap-2">
                    <a href="{{ route('laporan.exportPdf') }}" class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>
                    <a href="{{ route('laporan.exportExcel') }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $pinjam)
                            <tr>
                                <td>{{ $loop->iteration + $peminjamans->firstItem() - 1 }}</td>
                                <td>{{ $pinjam->anggota->nama }}</td>
                                <td>{{ $pinjam->buku->judul }}</td>
                                <td>{{ $pinjam->tgl_pinjam->format('d/m/Y') }}</td>
                                <td>
                                    @if($pinjam->tgl_kembali)
                                        {{ $pinjam->tgl_kembali->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pinjam->status == 'Dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $peminjamans->appends(['search' => $search])->links() }}
            </div>
        </div>
    </div>
@endsection