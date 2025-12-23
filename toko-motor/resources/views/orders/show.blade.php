@extends('layouts.app')

@section('title', 'Detail Pesanan #' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="container mt-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Pesanan</a></li>
            <li class="breadcrumb-item active">Detail #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-receipt"></i> 
                        Detail Pesanan #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Status Pesanan -->
                    <div class="mb-4">
                        <h5>Status Pesanan</h5>
                        @switch($order->status)
                            @case('pending')
                                <span class="badge badge-status bg-warning fs-6">
                                    <i class="fas fa-clock"></i> Menunggu Konfirmasi
                                </span>
                                @break
                            @case('dikonfirmasi')
                                <span class="badge badge-status bg-info fs-6">
                                    <i class="fas fa-check"></i> Dikonfirmasi
                                </span>
                                @break
                            @case('diproses')
                                <span class="badge badge-status bg-primary fs-6">
                                    <i class="fas fa-cog"></i> Sedang Diproses
                                </span>
                                @break
                            @case('selesai')
                                <span class="badge badge-status bg-success fs-6">
                                    <i class="fas fa-check-circle"></i> Selesai
                                </span>
                                @break
                            @case('dibatalkan')
                                <span class="badge badge-status bg-danger fs-6">
                                    <i class="fas fa-times-circle"></i> Dibatalkan
                                </span>
                                @break
                        @endswitch
                    </div>

                    <!-- Info Motor -->
                    <div class="mb-4">
                        <h5><i class="fas fa-motorcycle"></i> Informasi Motor</h5>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        @if($order->motor->gambar)
                                            <img src="{{ asset('storage/' . $order->motor->gambar) }}" 
                                                 alt="{{ $order->motor->nama }}" 
                                                 class="img-fluid rounded">
                                        @else
                                            <img src="https://via.placeholder.com/300x200?text=No+Image" 
                                                 class="img-fluid rounded" alt="No Image">
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <h5>{{ $order->motor->nama }}</h5>
                                        <p class="text-muted mb-2">
                                            {{ $order->motor->merk }} - {{ $order->motor->tipe }}
                                        </p>
                                        <table class="table table-sm">
                                            <tr>
                                                <td width="40%">Harga Satuan</td>
                                                <td><strong>{{ $order->motor->formatted_harga }}</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Jumlah</td>
                                                <td><strong>{{ $order->jumlah }} Unit</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Warna</td>
                                                <td>{{ $order->motor->warna }}</td>
                                            </tr>
                                            <tr>
                                                <td>Transmisi</td>
                                                <td>{{ ucfirst($order->motor->transmisi) }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Pembeli -->
                    <div class="mb-4">
                        <h5><i class="fas fa-user"></i> Informasi Pembeli</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $order->nama_pembeli }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $order->email }}</td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>{{ $order->telepon }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $order->alamat }}</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Total Pembayaran -->
                    <div class="card bg-light">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Total Pembayaran</h5>
                                <h3 class="text-primary mb-0">{{ $order->formatted_total_harga }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Timeline Status -->
            <div class="card shadow mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat</h5>
                </div>
                <div class="card-body">
                    <p><i class="fas fa-calendar"></i> Tanggal Pesanan:</p>
                    <p class="text-muted">{{ $order->created_at->format('d F Y, H:i') }}</p>
                    
                    <hr>
                    
                    <p><i class="fas fa-clock"></i> Terakhir Diupdate:</p>
                    <p class="text-muted">{{ $order->updated_at->format('d F Y, H:i') }}</p>
                </div>
            </div>

            <!-- Update Status (Admin) -->
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pesanan</label>
                            <select class="form-select" name="status" id="status" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="dikonfirmasi" {{ $order->status == 'dikonfirmasi' ? 'selected' : '' }}>
                                    Dikonfirmasi
                                </option>
                                <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>
                                <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-grid gap-2 mt-3">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
                <button onclick="window.print()" class="btn btn-outline-primary">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    @media print {
        .btn, .card-header, nav, footer {
            display: none !important;
        }
    }
</style>
@endsection
