<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // kirim data produk dalam bentuk JSON
    public function index()
    {
        $products = [
            ["id" => 1, "name" => "Laptop", "price" => 12000000],
            ["id" => 2, "name" => "Mouse", "price" => 150000],
            ["id" => 3, "name" => "Keyboard", "price" => 350000],
        ];

        return response()->json($products);
    }
}
