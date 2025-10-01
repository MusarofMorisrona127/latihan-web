<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return response()->json(Sale::with('items.product')->orderBy('id','desc')->get());
    }

    public function show(Sale $sale)
    {
        return response()->json($sale->load('items.product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $items = $validated['items'];

        // transaksi DB
        $sale = DB::transaction(function () use ($items) {
            $invoice = 'INV' . time() . rand(100, 999);
            $sale = Sale::create([
                'invoice_number' => $invoice,
                'total' => 0
            ]);

            $total = 0;
            foreach ($items as $it) {
                $product = Product::find($it['product_id']);
                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan');
                }
                if ($product->stock < $it['qty']) {
                    throw new \Exception('Stok tidak cukup untuk produk: ' . $product->name);
                }

                $price = $product->price;
                $subtotal = $price * $it['qty'];
                $total += $subtotal;

                // buat detail item penjualan
                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $product->id,
                    'qty'        => $it['qty'],
                    'price'      => $price,
                    'subtotal'   => $subtotal,
                ]);

                // kurangi stok produk
                $product->decrement('stock', $it['qty']);
            }

            // update total transaksi
            $sale->update(['total' => $total]);

            return $sale->load('items.product');
        });

        return response()->json($sale, 201);
    }
}
