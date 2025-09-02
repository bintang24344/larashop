@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Produk</h1>
    <p class="subtitle mb-0">Tambahkan produk baru ke dalam sistem</p>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.products.store') }}" class="row g-3" enctype="multipart/form-data">
    @csrf
    <div class="col-md-6">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required />
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga</label>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required />
    </div>
    <div class="col-md-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', 0) }}" class="form-control" required />
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar</label>
        <input type="file" name="image" class="form-control" accept="image/*" />
    </div>
    <div class="col-12">
        <button class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i>Batal</a>
    </div>
        </form>
    </div>
</div>
@endsection


