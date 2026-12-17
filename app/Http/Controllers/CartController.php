<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $items = $cart ? $cart->items : [];
        return view('cart', ['cart' => $items]);
    }

    public function store(Request $request)
{
    if (!Auth::check()) return redirect()->route('login');

    $cart = Cart::firstOrCreate(
        ['user_id' => Auth::id()],
        ['items' => []]
    );

    $currentItems = $cart->items ?? [];
    $productId = $request->product_id;

    // Gunakan key product_id supaya unik
    if (isset($currentItems[$productId])) {
        $currentItems[$productId]['qty'] += 1;
    } else {
        $currentItems[$productId] = [
            'product_id' => $productId,
            'name'       => $request->name,
            'price'      => $request->price,
            'image'      => $request->image ?? null,
            'qty'        => 1,
        ];
    }

    $cart->items = $currentItems;
    $cart->save();

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
}

}