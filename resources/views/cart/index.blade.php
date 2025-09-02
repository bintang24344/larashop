@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h1>
    <p class="subtitle mb-0">Kelola produk dalam keranjang belanja Anda</p>
</div>
<div class="table-responsive shadow">
    <table class="table table-bordered align-middle mb-0">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($items as $item)
                @php $subtotal = $item->product->price * $item->quantity; $total += $subtotal; @endphp
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                    <td style="max-width: 180px">
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control" />
                            <button class="btn btn-sm btn-secondary"><i class="bi bi-arrow-clockwise me-1"></i>Update</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">
                        <div class="empty-state">
                            <i class="bi bi-cart-x"></i>
                            <h5>Keranjang Belanja Kosong</h5>
                            <p class="mb-3">Belum ada produk dalam keranjang belanja Anda</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">
                                <i class="bi bi-arrow-left me-1"></i>Mulai Belanja
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="table-primary">
                <th colspan="3" class="text-end"><i class="bi bi-calculator me-1"></i>Total</th>
                <th colspan="2" class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>

@if($items->count())
    <div class="card shadow-sm mt-4 mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Informasi Checkout</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('checkout') }}">
                @csrf
                <div class="mb-3">
                    <label for="address" class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                    <textarea name="address" id="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Catatan (Opsional)</label>
                    <textarea name="description" id="description" class="form-control" rows="2">{{ old('description') }}</textarea>
                    <div class="form-text">Tambahkan catatan khusus untuk pesanan Anda</div>
                </div>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="dummy">Dummy</option>
                        <option value="paypal">PayPal (Dummy)</option>
                    </select>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Yakin ingin checkout?')"><i class="bi bi-credit-card me-1"></i>Checkout</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection


