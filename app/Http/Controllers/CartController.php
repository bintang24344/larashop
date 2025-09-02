<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();
        return view('cart.index', compact('items'));
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);
        $quantity = $data['quantity'] ?? 1;

        $item = CartItem::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $item->save();

        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeCartItem($item);
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);
        $item->update(['quantity' => $data['quantity']]);
        return back()->with('success', 'Jumlah diperbarui');
    }

    public function remove(CartItem $item)
    {
        $this->authorizeCartItem($item);
        $item->delete();
        return back()->with('success', 'Item dihapus');
    }

    private function authorizeCartItem(CartItem $item): void
    {
        abort_unless($item->user_id === Auth::id(), 403);
    }
}
