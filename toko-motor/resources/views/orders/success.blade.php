@extends('layouts.app')

@section('title', 'Pesanan Berhasil - Toko Motor Online')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    </div>
                    
                    <h1 class="text-success mb-3">Pesanan Berhasil!</h1>
                    <p class="lead mb-4">
                        Terima kasih telah melakukan pemesanan di Toko Motor Online.
                    </p>
                    
                    <div class="alert alert-info text-start">
                        <h5><i class="fas fa-info-circle"></i> Langkah Selanjutnya:</h5>
                        <ol class="mb-0">
                            <li>Tim kami akan segera menghubungi Anda melalui email atau telepon</li>
                            <li>Konfirmasi detail pesanan dan pengiriman</li>
                            <li>Lakukan pembayaran sesuai instruksi yang diberikan</li>
                            <li>Motor akan dikirim setelah pembayaran dikonfirmasi</li>
                        </ol>
                    </div>

                    <div class="alert alert-warning text-start">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Penting:</strong> Simpan email konfirmasi yang kami kirimkan sebagai bukti pesanan Anda.
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ route('motors.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-motorcycle"></i> Lihat Motor Lainnya
                        </a>
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list"></i> Lihat Daftar Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
