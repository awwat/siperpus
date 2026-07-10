@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('page_title', 'Pengembalian Buku')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="mb-4">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Anggota</th>
                        <td>{{ $peminjaman->anggota->nama }}</td>
                    </tr>
                    <tr>
                        <th>Buku</th>
                        <td>{{ $peminjaman->buku->judul }} ({{ $peminjaman->buku->kode_buku }})</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $peminjaman->tgl_pinjam->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td><span class="badge bg-warning text-dark">Dipinjam</span></td>
                    </tr>
                </table>
            </div>

            <form action="{{ route('peminjaman.prosesKembalikan', $peminjaman->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tgl_kembali" class="form-label">Tanggal Kembali</label>
                    <input type="date" class="form-control @error('tgl_kembali') is-invalid @enderror" 
                           id="tgl_kembali" name="tgl_kembali" 
                           value="{{ old('tgl_kembali', date('Y-m-d')) }}" required>
                    @error('tgl_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Konfirmasi Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection