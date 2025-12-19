@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-cube me-2"></i>Daftar Produk</h4>
                <a href="{{ route('produk.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </a>
            </div>
            <div class="card-body">
                @if($produks->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-cube fa-4x text-muted mb-3"></i>
                        <h5>Belum ada produk</h5>
                        <p class="text-muted">Mulai dengan menambahkan produk pertama Anda.</p>
                        <a href="{{ route('produk.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Tambah Produk
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produks as $index => $produk)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if($produk->gambar)
                                            <img src="{{ asset('images/' . $produk->gambar) }}"
                                                 alt="{{ $produk->nama_produk }}"
                                                 class="img-thumbnail"
                                                 width="50"
                                                 height="50">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-cube text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $produk->nama_produk }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $produk->kategori->nama_kategori }}</span>
                                    </td>
                                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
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
                                        <form id="delete-form-{{ $produk->id }}"
                                              action="{{ route('produk.destroy', $produk) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-sm btn-danger btn-action"
                                                    onclick="confirmDelete('delete-form-{{ $produk->id }}', 'Produk {{ $produk->nama_produk }}')"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
