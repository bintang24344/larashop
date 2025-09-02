@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-eye me-2"></i>Detail Transaksi #{{ $transaction->id }}</h1>
    <p class="subtitle mb-0">Informasi lengkap tentang transaksi ini</p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <div class="text-muted small">User</div>
                <div class="fw-bold">{{ $transaction->user->name }}</div>
                <div class="text-muted small">{{ $transaction->user->email }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Status</div>
                <div class="fw-bold"><span class="badge bg-success">{{ ucfirst($transaction->status) }}</span></div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Metode Pembayaran</div>
                <div class="fw-bold">{{ $transaction->payment_method }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Total</div>
                <div class="fw-bold text-primary price">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="text-muted small">Alamat Pengiriman</div>
                <div class="fw-bold">{{ $transaction->address ?? 'Tidak ada alamat' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Catatan</div>
                <div class="fw-bold">{{ $transaction->description ?? 'Tidak ada catatan' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive shadow">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->items as $it)
            <tr>
                <td>{{ $it->product->name }}</td>
                <td>Rp {{ number_format($it->price, 0, ',', '.') }}</td>
                <td>{{ $it->quantity }}</td>
                <td>Rp {{ number_format($it->price * $it->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
@endsection


