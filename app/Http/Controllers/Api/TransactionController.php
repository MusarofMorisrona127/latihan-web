<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        return response()->json(Transaction::with('details.product')->orderBy('id','desc')->get());
    }

    public function show(Transaction $transaction)
    {
        return response()->json($transaction->load('details.product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.quantity'   => 'required|integer|min:1',
            'details.*.price'      => 'required|numeric|min:0',
        ]);

        $transaction = DB::transaction(function () use ($validated) {
            $invoice = 'INV' . time() . rand(100, 999);
            $transaction = Transaction::create([
                'invoice_number' => $invoice,
                'total' => 0,
                'pay'   => 0,
                'change'=> 0,
            ]);

            $total = 0;
            foreach ($validated['details'] as $detail) {
                $product = Product::findOrFail($detail['product_id']);

                if ($product->stock < $detail['quantity']) {
                    throw new \Exception('Stok tidak cukup untuk produk: ' . $product->name);
                }

                $subtotal = $detail['quantity'] * $detail['price'];
                $total += $subtotal;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'quantity'       => $detail['quantity'],
                    'price'          => $detail['price'],
                    'subtotal'       => $subtotal,
                ]);

                // Kurangi stok produk
                $product->decrement('stock', $detail['quantity']);
            }

            $transaction->update(['total' => $total]);
            return $transaction->load('details.product');
        });

        return response()->json($transaction, 201);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json(null, 204);
    }
}
