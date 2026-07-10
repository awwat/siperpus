@extends('layouts.app')

@section('title', 'QR Code Buku')
@section('page_title', 'QR Code Buku: ' . $buku->judul)

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center">
            <div class="mb-3">
                {!! $qr !!}
            </div>
            <h5>{{ $buku->judul }}</h5>
            <p class="text-muted">Kode: {{ $buku->kode_buku }}</p>
            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>
@endsection