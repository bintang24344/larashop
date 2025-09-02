<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        $items = CartItem::with('product')->where('user_id', Auth::id())->get();
        abort_if($items->isEmpty(), 400, 'Keranjang kosong');

        $data = $request->validate([
            'payment_method' => ['nullable', 'in:dummy,paypal'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
        
        $paymentMethod = $data['payment_method'] ?? 'dummy';
        $address = $data['address'];
        $description = $data['description'] ?? null;

        $transaction = DB::transaction(function () use ($items, $paymentMethod, $address, $description) {
            $total = 0;
            foreach ($items as $item) {
                $total += $item->product->price * $item->quantity;
            }

            $trx = Transaction::create([
                'user_id' => Auth::id(),
                'status' => 'paid',
                'total_amount' => $total,
                'payment_method' => $paymentMethod,
                'payment_reference' => ($paymentMethod === 'paypal' ? 'PAYPAL-' : 'PAY-') . now()->format('YmdHis') . '-' . Auth::id(),
                'address' => $address,
                'description' => $description,
            ]);

            foreach ($items as $item) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // reduce stock
                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', Auth::id())->delete();

            return $trx;
        });

        return redirect()->route('orders.index')->with('success', 'Pembayaran berhasil. ID: ' . $transaction->id);
    }

    public function orders()
    {
        $orders = Transaction::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        return view('orders.index', compact('orders'));
    }
}
