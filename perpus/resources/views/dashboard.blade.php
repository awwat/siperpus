@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4">
    {{-- Card Total Buku --}}
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-square bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="bi bi-book-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Buku</h6>
                    <h3 class="fw-bold mb-0">{{ $totalBuku }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Total Anggota --}}
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-square bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="bi bi-people-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Anggota</h6>
                    <h3 class="fw-bold mb-0">{{ $totalAnggota }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Buku Dipinjam --}}
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-square bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                    <i class="bi bi-arrow-left-right fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Buku Dipinjam</h6>
                    <h3 class="fw-bold mb-0">{{ $totalDipinjam }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Buku Tersedia --}}
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon-square bg-info bg-opacity-10 text-info rounded-3 p-3">
                    <i class="bi bi-check-circle-fill fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Buku Tersedia</h6>
                    <h3 class="fw-bold mb-0">{{ $totalTersedia }}</h3>
                </div>
            </div>
        </div>
    </div>
</div> {{-- Tutup row pertama --}}

@if($bukuHabis->count() > 0)
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Perhatian!</strong> Ada {{ $bukuHabis->count() }} buku yang stoknya habis:
        <ul class="mb-0 mt-1">
            @foreach($bukuHabis as $b)
                <li>{{ $b->judul }} ({{ $b->kode_buku }})</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Row untuk Grafik --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <h5 class="card-title">Grafik Peminjaman 6 Bulan Terakhir</h5>
                <canvas id="chartPeminjaman" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartPeminjaman').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: @json($dataGrafik),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: '#0d6efd',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endpush