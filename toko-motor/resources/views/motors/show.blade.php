@extends('layouts.app')

@section('title', $motor->nama . ' - Toko Motor Online')

@section('content')
<div class="container mt-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('motors.index') }}">Daftar Motor</a></li>
            <li class="breadcrumb-item active">{{ $motor->nama }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-6 mb-4">
            @if($motor->gambar)
                <img src="{{ asset('storage/' . $motor->gambar) }}" class="img-fluid rounded shadow" alt="{{ $motor->nama }}">
            @else
                <img src="https://via.placeholder.com/600x400?text=No+Image" class="img-fluid rounded shadow" alt="No Image">
            @endif
        </div>

        <div class="col-md-6">
            <h1 class="mb-3">{{ $motor->nama }}</h1>
            
            <div class="mb-3">
                <span class="badge bg-info fs-6">{{ $motor->tahun }}</span>
                <span class="badge bg-secondary fs-6">{{ $motor->cc }} CC</span>
                <span class="badge bg-dark fs-6">{{ ucfirst($motor->transmisi) }}</span>
            </div>

            <h2 class="text-primary mb-4">{{ $motor->formatted_harga }}</h2>

            <table class="table table-bordered">
                <tr>
                    <th width="40%"><i class="fas fa-tag"></i> Merk</th>
                    <td>{{ $motor->merk }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-car"></i> Tipe</th>
                    <td>{{ $motor->tipe }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-calendar"></i> Tahun</th>
                    <td>{{ $motor->tahun }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-palette"></i> Warna</th>
                    <td>{{ $motor->warna }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-tachometer-alt"></i> Kapasitas Mesin</th>
                    <td>{{ $motor->cc }} CC</td>
                </tr>
                <tr>
                    <th><i class="fas fa-cog"></i> Transmisi</th>
                    <td>{{ ucfirst($motor->transmisi) }}</td>
                </tr>
                <tr>
                    <th><i class="fas fa-box"></i> Stok</th>
                    <td>
                        @if($motor->stok > 0)
                            <span class="badge bg-success">{{ $motor->stok }} Unit Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Deskripsi</h5>
                </div>
                <div class="card-body">
                    <p>{{ $motor->deskripsi }}</p>
                </div>
            </div>

            <div class="d-grid gap-2">
                @if($motor->stok > 0)
                    <a href="{{ route('orders.create', $motor->id) }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                    </a>
                @else
                    <button class="btn btn-secondary btn-lg" disabled>
                        <i class="fas fa-times-circle"></i> Stok Habis
                    </button>
                @endif
                
                <a href="{{ route('motors.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
