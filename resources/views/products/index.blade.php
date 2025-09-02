@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Produk</h1>
            <p class="subtitle mb-0">Temukan produk terbaik untuk kebutuhan Anda</p>
        </div>
        <div class="col-md-4">
            <form method="GET" action="{{ route('home') }}" class="d-flex">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="form-control me-2" />
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
            </form>
        </div>
    </div>
</div>
<div class="row g-4">
@foreach($products as $product)
    <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card h-100 product-card">
            @if($product->image_url)
                <div class="card-img-wrapper">
                    <img src="{{ Str::startsWith($product->image_url, ['http://','https://']) ? $product->image_url : asset('storage/'.$product->image_url) }}" class="card-img-top" alt="{{ $product->name }}">
                    <div class="card-img-overlay d-flex align-items-end justify-content-end">
                        <span class="badge bg-secondary stock-badge">
                            <i class="bi bi-box me-1"></i>{{ $product->stock }}
                        </span>
                    </div>
                </div>
            @else
                <div class="card-img-wrapper">
                    <div class="placeholder-img d-flex align-items-center justify-content-center">
                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                    </div>
                    <div class="card-img-overlay d-flex align-items-end justify-content-end">
                        <span class="badge bg-secondary stock-badge">
                            <i class="bi bi-box me-1"></i>{{ $product->stock }}
                        </span>
                    </div>
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $product->name }}</h5>
                @if($product->description)
                    <p class="card-text small text-muted mb-2">{{ Str::limit($product->description, 80) }}</p>
                @endif
                <div class="price-wrapper mb-3">
                    <p class="card-text fw-bold mb-0 price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
                @auth
                @if(auth()->user()->role === 'User')
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto">
                        @csrf
                        <div class="input-group">
                            <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" class="form-control" />
                            <button class="btn btn-primary" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus me-1"></i>{{ $product->stock < 1 ? 'Habis' : 'Tambah' }}
                            </button>
                        </div>
                    </form>
                @endif
                @endauth
            </div>
        </div>
    </div>
@endforeach
</div>

<div class="mt-3">
    {{ $products->appends(request()->query())->links() }}
</div>
@endsection


