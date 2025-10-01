<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class TransactionDetailController extends Controller
{
    public function index()
    {
        return response()->json(TransactionDetail::with(['transaction', 'product'])->get());
    }

    public function show(TransactionDetail $transactionDetail)
    {
        return response()->json($transactionDetail->load(['transaction', 'product']));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'product_id'     => 'required|exists:products,id',
            'quantity'       => 'required|integer|min:1',
            'price'          => 'required|numeric|min:0',
            'subtotal'       => 'required|numeric|min:0',
        ]);

        $transactionDetail = TransactionDetail::create($validated);
        return response()->json($transactionDetail, 201);
    }

    public function update(Request $request, TransactionDetail $transactionDetail)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'price'    => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $transactionDetail->update($validated);
        return response()->json($transactionDetail);
    }

    public function destroy(TransactionDetail $transactionDetail)
    {
        $transactionDetail->delete();
        return response()->json(null, 204);
    }
}
