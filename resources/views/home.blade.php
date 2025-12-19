@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-home me-2"></i>Selamat Datang di Sistem Manajemen Produk</h4>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary">
                            <div class="card-body">
                                <i class="fas fa-cube fa-3x text-primary mb-3"></i>
                                <h5 class="card-title">Manajemen Produk</h5>
                                <p class="card-text">Kelola data produk dengan mudah. Tambah, edit, dan hapus produk.</p>
                                <a href="{{ route('produk.index') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-1"></i> Kelola Produk
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card border-success">
                            <div class="card-body">
                                <i class="fas fa-tags fa-3x text-success mb-3"></i>
                                <h5 class="card-title">Manajemen Kategori</h5>
                                <p class="card-text">Kelola kategori produk untuk pengorganisasian yang lebih baik.</p>
                                <a href="{{ route('kategori.index') }}" class="btn btn-success">
                                    <i class="fas fa-arrow-right me-1"></i> Kelola Kategori
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5>Statistik Sistem</h5>
                    <div class="row">
                        <div class="col-md-3 col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Produk</h6>
                                    <h3>{{ $totalProduk ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Kategori</h6>
                                    <h3>{{ $totalKategori ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Stok Tersedia</h6>
                                    <h3>{{ $totalStok ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nilai Inventaris</h6>
                                    <h3>Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
