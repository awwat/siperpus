@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page_title', 'Data Peminjaman')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            {{-- Alert Sukses --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Alert Error (jika ada) --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari anggota/buku..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-primary ms-2" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Peminjaman
                </a>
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
                            <th>Aksi</th>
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
                                <td>
                                    @if($pinjam->status == 'Dipinjam')
                                        <a href="{{ route('peminjaman.kembalikan', $pinjam->id) }}" class="btn btn-sm btn-success">
                                            <i class="bi bi-arrow-return-left"></i> Kembalikan
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data peminjaman.</td>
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