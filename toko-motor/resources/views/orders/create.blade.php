@extends('layouts.app')

@section('title', 'Pesan Motor - ' . $motor->nama)

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card">
                @if($motor->gambar)
                    <img src="{{ asset('storage/' . $motor->gambar) }}" class="card-img-top" alt="{{ $motor->nama }}">
                @else
                    <img src="https://via.placeholder.com/400x300?text=No+Image" class="card-img-top" alt="No Image">
                @endif
                <div class="card-body">
                    <h4>{{ $motor->nama }}</h4>
                    <p class="text-muted">{{ $motor->merk }} - {{ $motor->tipe }}</p>
                    <h3 class="text-primary">{{ $motor->formatted_harga }}</h3>
                    <p><i class="fas fa-box"></i> Stok: <span class="badge bg-success">{{ $motor->stok }} Unit</span></p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Form Pemesanan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                        @csrf
                        <input type="hidden" name="motor_id" value="{{ $motor->id }}">

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Unit <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}" 
                                   min="1" max="{{ $motor->stok }}" required>
                            <div class="form-text">Stok tersedia: {{ $motor->stok }} unit</div>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total Harga</label>
                            <h4 class="text-primary" id="totalHarga">{{ $motor->formatted_harga }}</h4>
                        </div>

                        <hr>

                        <h5 class="mb-3">Data Pembeli</h5>

                        <div class="mb-3">
                            <label for="nama_pembeli" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_pembeli') is-invalid @enderror" 
                                   id="nama_pembeli" name="nama_pembeli" value="{{ old('nama_pembeli') }}" required>
                            @error('nama_pembeli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('telepon') is-invalid @enderror" 
                                   id="telepon" name="telepon" value="{{ old('telepon') }}" 
                                   placeholder="08xxxxxxxxxx" required>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      id="alamat" name="alamat" rows="4" required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            Setelah pesanan dikirim, kami akan menghubungi Anda untuk konfirmasi pembayaran dan pengiriman.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> Kirim Pesanan
                            </button>
                            <a href="{{ route('motors.show', $motor->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jumlahInput = document.getElementById('jumlah');
        const totalHargaDisplay = document.getElementById('totalHarga');
        const hargaPerUnit = {{ $motor->harga }};

        jumlahInput.addEventListener('input', function() {
            const jumlah = parseInt(this.value) || 1;
            const total = hargaPerUnit * jumlah;
            totalHargaDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    });
</script>
@endsection
