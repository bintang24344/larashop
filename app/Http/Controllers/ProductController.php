<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
	public function index()
	{
		$query = Product::query();
		
		if (request('search')) {
			$query->where('name', 'like', '%' . request('search') . '%')
				  ->orWhere('description', 'like', '%' . request('search') . '%');
		}
		
		$products = $query->latest()->paginate(12);
		return view('products.index', compact('products'));
	}

	public function create()
	{
		return view('admin.products.create');
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'price' => ['required', 'numeric', 'min:0'],
			'stock' => ['required', 'integer', 'min:0'],
			'image_url' => ['nullable', 'url'],
		]);
		Product::create($data);
		return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan');
	}

	public function edit(Product $product)
	{
		return view('admin.products.edit', compact('product'));
	}

	public function update(Request $request, Product $product)
	{
		$data = $request->validate([
			'name' => ['required', 'string', 'max:255'],
			'description' => ['nullable', 'string'],
			'price' => ['required', 'numeric', 'min:0'],
			'stock' => ['required', 'integer', 'min:0'],
			'image_url' => ['nullable', 'url'],
		]);
		$product->update($data);
		return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui');
	}

	public function destroy(Product $product)
	{
		$product->delete();
		return redirect()->route('admin.products.index')->with('success', 'Produk dihapus');
	}
}
