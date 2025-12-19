@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-cube me-2"></i>Detail Produk</h4>
                <div>
                    <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        @if($produk->gambar)
                            <img src="{{ asset('images/' . $produk->gambar) }}"
                                 alt="{{ $produk->nama_produk }}"
                                 class="img-fluid rounded mb-3">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="height: 250px;">
                                <i class="fas fa-cube fa-5x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Produk</th>
                                <td>{{ $produk->nama_produk }}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>
                                    <span class="badge bg-secondary">{{ $produk->kategori->nama_kategori }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $produk->deskripsi }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>
                                    @if($produk->stok > 10)
                                        <span class="badge bg-success">{{ $produk->stok }} unit</span>
                                    @elseif($produk->stok > 0)
                                        <span class="badge bg-warning">{{ $produk->stok }} unit</span>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Nilai Inventaris</th>
                                <td class="fw-bold">
                                    Rp {{ number_format($produk->harga * $produk->stok, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $produk->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui</th>
                                <td>{{ $produk->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
