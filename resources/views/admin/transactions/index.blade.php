@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-people me-2"></i>User Transaksi</h1>
    <p class="subtitle mb-0">Kelola dan pantau semua transaksi pengguna</p>
</div>
<div class="table-responsive shadow">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Total</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>#{{ $trx->id }}</td>
                <td>{{ $trx->user->name }}</td>
                <td>{{ ucfirst($trx->status) }}</td>
                <td>{{ $trx->payment_method }}</td>
                <td>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                <td><a class="btn btn-sm btn-secondary" href="{{ route('admin.transactions.show', $trx) }}"><i class="bi bi-eye me-1"></i>Detail</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $transactions->links() }}
@endsection


