@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-tag me-2"></i>Detail Kategori</h4>
                <div>
                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Kategori</th>
                                <td>{{ $kategori->nama_kategori }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $kategori->deskripsi ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Produk</th>
                                <td>
                                    <span class="badge bg-info">{{ $kategori->produks->count() }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $kategori->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui</th>
                                <td>{{ $kategori->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($kategori->produks->count() > 0)
                <div class="mt-4">
                    <h5><i class="fas fa-cubes me-2"></i>Produk dalam Kategori Ini</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Produk</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategori->produks as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($produk->gambar)
                                                <img src="{{ asset('images/' . $produk->gambar) }}"
                                                     alt="{{ $produk->nama_produk }}"
                                                     class="img-thumbnail me-2"
                                                     width="40"
                                                     height="40">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center me-2"
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-cube text-muted"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ $produk->nama_produk }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($produk->deskripsi, 50) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-success">
                                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($produk->stok > 10)
                                            <span class="badge bg-success">{{ $produk->stok }}</span>
                                        @elseif($produk->stok > 0)
                                            <span class="badge bg-warning">{{ $produk->stok }}</span>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($produk->stok > 10)
                                            <span class="badge bg-success">Tersedia</span>
                                        @elseif($produk->stok > 0)
                                            <span class="badge bg-warning">Terbatas</span>
                                        @else
                                            <span class="badge bg-danger">Kosong</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('produk.show', $produk) }}"
                                           class="btn btn-sm btn-info btn-action"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('produk.edit', $produk) }}"
                                           class="btn btn-sm btn-warning btn-action"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Stok</h6>
                                    <h4>{{ $kategori->produks->sum('stok') }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nilai Inventaris</h6>
                                    <h4>Rp {{ number_format($kategori->produks->sum(function($produk) {
                                        return $produk->harga * $produk->stok;
                                    }), 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Rata-rata Harga</h6>
                                    <h4>Rp {{ number_format($kategori->produks->avg('harga'), 0, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Belum ada produk dalam kategori ini.
                    <a href="{{ route('produk.create') }}" class="alert-link">Tambahkan produk pertama</a>.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
