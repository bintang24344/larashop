@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Pembelian</h1>
    <p class="subtitle mb-0">Lihat semua transaksi yang telah Anda lakukan</p>
</div>
<div class="table-responsive shadow">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->payment_method }}</td>
                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr class="table-light">
                <td colspan="5">
                    <div class="row">
                        @foreach($order->items as $it)
                            <div class="col-md-6">
                                <span class="badge bg-info me-2">{{ $it->product->name }}</span>
                                <small class="text-muted">x{{ $it->quantity }} = Rp {{ number_format($it->price * $it->quantity, 0, ',', '.') }}</small>
                            </div>
                        @endforeach
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center">
                    <div class="empty-state">
                        <i class="bi bi-clock-history"></i>
                        <h5>Belum Ada Transaksi</h5>
                        <p class="mb-3">Anda belum melakukan transaksi apapun</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-1"></i>Mulai Belanja
                        </a>
                    </div>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{ $orders->links() }}
@endsection


