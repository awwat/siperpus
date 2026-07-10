@extends('layouts.app')

@section('title', 'Data Buku')
@section('page_title', 'Data Buku')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <form action="{{ route('buku.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul/penulis/kode..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-primary ms-2" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <a href="{{ route('buku.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Buku
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Cover</th>
                            <th>Kode</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bukus as $buku)
                            <tr>
                                <td>{{ $loop->iteration + $bukus->firstItem() - 1 }}</td>
                                <td>
                                    @if($buku->cover_img)
                                        <img src="{{ asset('storage/covers/' . $buku->cover_img) }}" alt="Cover" width="60" class="rounded shadow-sm">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $buku->kode_buku }}</td>
                                <td>{{ $buku->judul }}</td>
                                <td>{{ $buku->penulis }}</td>
                                <td>{{ $buku->penerbit }}</td>
                                <td>{{ $buku->tahun }}</td>
                                <td>{{ $buku->stok }}</td>
                                <td>
                                    <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="{{ route('buku.qrcode', $buku->id) }}" class="btn btn-sm btn-info" title="QR Code">
                                        <i class="bi bi-qr-code"></i>
                                    </a>
                                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($bukus->hasPages())
                <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 mt-3">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0">
                            @if ($bukus->onFirstPage())
                                <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $bukus->previousPageUrl() }}&search={{ $search }}"><i class="bi bi-chevron-left"></i></a></li>
                            @endif

                            @foreach ($bukus->getUrlRange(1, $bukus->lastPage()) as $page => $url)
                                @if ($page == $bukus->currentPage())
                                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $url }}&search={{ $search }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            @if ($bukus->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $bukus->nextPageUrl() }}&search={{ $search }}"><i class="bi bi-chevron-right"></i></a></li>
                            @else
                                <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                            @endif
                        </ul>
                    </nav>
                    <small class="text-muted">
                        {{ $bukus->firstItem() }} – {{ $bukus->lastItem() }} dari {{ $bukus->total() }} data
                    </small>
                </div>
            @endif
        </div>
    </div>
@endsection