@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page_title', 'Data Anggota')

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

            {{-- Search & Tombol Tambah --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <form action="{{ route('anggota.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
                    <input type="text" name="search" class="form-control" placeholder="Cari anggota..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-primary ms-2" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <a href="{{ route('anggota.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Tambah Anggota
                </a>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $anggota)
                            <tr>
                                <td>{{ $loop->iteration + $anggotas->firstItem() - 1 }}</td>
                                <td>{{ $anggota->nama }}</td>
                                <td>{{ $anggota->alamat }}</td>
                                <td>{{ $anggota->no_hp }}</td>
                                <td>{{ $anggota->email }}</td>
                                <td>
                                    <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                                <td colspan="6" class="text-center">Tidak ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
                @if ($anggotas->hasPages())
                    <div class="d-flex justify-content-center align-items-center flex-wrap gap-2 mt-3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- Previous --}}
                                @if ($anggotas->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $anggotas->previousPageUrl() }}&search={{ $search }}"><i class="bi bi-chevron-left"></i></a></li>
                                @endif

                                {{-- Page Numbers --}}
                                @foreach ($anggotas->getUrlRange(1, $anggotas->lastPage()) as $page => $url)
                                    @if ($page == $anggotas->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}&search={{ $search }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next --}}
                                @if ($anggotas->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $anggotas->nextPageUrl() }}&search={{ $search }}"><i class="bi bi-chevron-right"></i></a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                                @endif
                            </ul>
                        </nav>
                        <small class="text-muted">
                            {{ $anggotas->firstItem() }} – {{ $anggotas->lastItem() }} dari {{ $anggotas->total() }} data
                        </small>
                    </div>
                @endif
        </div>
    </div>
@endsection