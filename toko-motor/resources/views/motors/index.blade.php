@extends('layouts.app')

@section('title', 'Daftar Motor - Toko Motor Online')

@section('content')
<div class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold">Selamat Datang di Toko Motor</h1>
        <p class="lead">Temukan motor impian Anda dengan harga terbaik</p>
        
        <!-- Search Form -->
        <form action="{{ route('motors.search') }}" method="GET" class="mt-4">
            <div class="input-group input-group-lg">
                <input type="text" name="q" class="form-control" placeholder="Cari motor berdasarkan nama, merk, atau tipe..." value="{{ $query ?? '' }}">
                <button class="btn btn-light" type="submit">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="fas fa-motorcycle"></i> Daftar Motor</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('motors.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Motor Baru
            </a>
        </div>
    </div>

    @if($motors->isEmpty())
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> Belum ada motor yang tersedia.
        </div>
    @else
        <div class="row">
            @foreach($motors as $motor)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        @if($motor->gambar)
                            <img src="{{ asset('storage/' . $motor->gambar) }}" class="card-img-top motor-image" alt="{{ $motor->nama }}">
                        @else
                            <img src="https://via.placeholder.com/400x250?text=No+Image" class="card-img-top motor-image" alt="No Image">
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $motor->nama }}</h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-tag"></i> {{ $motor->merk }} - {{ $motor->tipe }}
                            </p>
                            
                            <div class="mb-2">
                                <span class="badge bg-info">{{ $motor->tahun }}</span>
                                <span class="badge bg-secondary">{{ $motor->cc }} CC</span>
                                <span class="badge bg-dark">{{ ucfirst($motor->transmisi) }}</span>
                            </div>
                            
                            <p class="mb-2">
                                <i class="fas fa-palette"></i> Warna: {{ $motor->warna }}
                            </p>
                            
                            <h4 class="text-primary">{{ $motor->formatted_harga }}</h4>
                            
                            <p class="mb-2">
                                <i class="fas fa-box"></i> Stok: 
                                @if($motor->stok > 0)
                                    <span class="badge bg-success">{{ $motor->stok }} Unit</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </p>
                            
                            <p class="card-text">{{ Str::limit($motor->deskripsi, 80) }}</p>
                        </div>
                        
                        <div class="card-footer bg-transparent">
                            <div class="d-grid gap-2">
                                <a href="{{ route('motors.show', $motor->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                                @if($motor->stok > 0)
                                    <a href="{{ route('orders.create', $motor->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                                    </a>
                                @endif
                            </div>
                            <div class="d-flex gap-2 mt-2">
                                <a href="{{ route('motors.edit', $motor->id) }}" class="btn btn-warning btn-sm flex-fill">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('motors.destroy', $motor->id) }}" method="POST" class="flex-fill" onsubmit="return confirm('Yakin ingin menghapus motor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $motors->links() }}
        </div>
    @endif
</div>
@endsection
