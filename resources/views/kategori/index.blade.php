@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-tags me-2"></i>Daftar Kategori</h4>
                <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Kategori
                </a>
            </div>
            <div class="card-body">
                @if($kategoris->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                        <h5>Belum ada kategori</h5>
                        <p class="text-muted">Mulai dengan menambahkan kategori pertama Anda.</p>
                        <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Tambah Kategori
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Jumlah Produk</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategoris as $index => $kategori)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $kategori->nama_kategori }}</td>
                                    <td>{{ $kategori->deskripsi ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $kategori->produks->count() }}</span>
                                    </td>
                                    <td>{{ $kategori->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('kategori.show', $kategori) }}"
                                           class="btn btn-sm btn-info btn-action"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('kategori.edit', $kategori) }}"
                                           class="btn btn-sm btn-warning btn-action"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="delete-form-{{ $kategori->id }}"
                                              action="{{ route('kategori.destroy', $kategori) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    class="btn btn-sm btn-danger btn-action"
                                                    onclick="confirmDelete('delete-form-{{ $kategori->id }}', 'Kategori {{ $kategori->nama_kategori }}')"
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
