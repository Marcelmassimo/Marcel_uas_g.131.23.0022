@extends('layouts.app')

@section('title', 'Daftar Pesanan - Toko Motor Online')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-shopping-cart"></i> Daftar Pesanan</h2>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle"></i> Belum ada pesanan yang masuk.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Motor</th>
                        <th>Pembeli</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong></td>
                            <td>
                                <strong>{{ $order->motor->nama }}</strong><br>
                                <small class="text-muted">{{ $order->motor->merk }} - {{ $order->motor->tipe }}</small>
                            </td>
                            <td>
                                {{ $order->nama_pembeli }}<br>
                                <small class="text-muted">
                                    <i class="fas fa-envelope"></i> {{ $order->email }}<br>
                                    <i class="fas fa-phone"></i> {{ $order->telepon }}
                                </small>
                            </td>
                            <td class="text-center">{{ $order->jumlah }} Unit</td>
                            <td>{{ $order->formatted_total_harga }}</td>
                            <td>
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge badge-status bg-warning">Pending</span>
                                        @break
                                    @case('dikonfirmasi')
                                        <span class="badge badge-status bg-info">Dikonfirmasi</span>
                                        @break
                                    @case('diproses')
                                        <span class="badge badge-status bg-primary">Diproses</span>
                                        @break
                                    @case('selesai')
                                        <span class="badge badge-status bg-success">Selesai</span>
                                        @break
                                    @case('dibatalkan')
                                        <span class="badge badge-status bg-danger">Dibatalkan</span>
                                        @break
                                @endswitch
                            </td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
