<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
public function addToCart(Request $request)
{
    $product = Produk::find($request->id);

    if (!$product) {
        return redirect()->back()->with('error', 'Produk tidak ditemukan di database!');
    }

    $cart = Session::get('cart', []);
    $id = $product->id; // Gunakan ID asli dari database

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    } else {
        $cart[$id] = [
            "name"  => $product->namaproduk,
            "qty"   => 1,
            "price" => $product->harga ?? 1050000, 
            "image" => $product->gambar
        ];
    }

    Session::put('cart', $cart);
    Session::save(); 

    return redirect()->back()->with('success', 'Produk ' . $product->namaproduk . ' berhasil masuk keranjang!');
}

    
}