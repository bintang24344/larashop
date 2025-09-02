@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Produk</h1>
    <p class="subtitle mb-0">Edit informasi produk yang sudah ada</p>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="row g-3" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required />
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control" required />
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required />
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar</label>
        <input type="file" name="image" class="form-control" accept="image/*" />
        @if($product->image_url)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-height: 100px">
                <a href="{{ route('admin.products.delete-image', $product) }}" class="btn btn-sm btn-danger"><i class="bi bi-x-circle me-1"></i>Hapus Gambar</a>
            </div>
        @endif
    </div>
    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary"><i class="bi bi-x me-1"></i>Batal</a>
    </div>
    </form>
</div>
</div>
@endsection


