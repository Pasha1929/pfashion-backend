<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Cart; // PENTING: Tambahkan Model Cart
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    // HALAMAN CHECKOUT
    public function checkout()
    {
        // AMBIL DARI DATABASE (Bukan Session)
        $cartData = Cart::where('user_id', Auth::id())->first();
        
        // Ambil items array-nya
        $cart = $cartData ? $cartData->items : [];

        // Kalau kosong, tendang balik
        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang kosong!');
        }

        return view('checkout', compact('cart'));
    }

    // PROSES BAYAR
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required'
        ]);

        // 1. AMBIL DATA DARI DB
        $cartData = Cart::where('user_id', Auth::id())->first();
        $cartItems = $cartData ? $cartData->items : [];

        if (empty($cartItems)) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        DB::transaction(function () use ($cartItems, $request, $cartData) {

            // 2. HITUNG TOTAL
            $total = 0;
            foreach ($cartItems as $item) {
                $total += $item['price'] * $item['qty'];
            }

            // 3. BUAT ORDER
            $order = Order::create([
                'user_id' => Auth::id(),
                'payment_method' => $request->payment_method,
                'total' => $total
            ]);

            // 4. PINDAHKAN ITEM KERANJANG KE ORDER ITEM
            foreach ($cartItems as $item) {
                // Cek Stok Produk Asli
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception('Stok produk ' . $product->name . ' habis!');
                }

                // Kurangi Stok
                $product->decrement('stock', $item['qty']);

                // Masukkan ke Order Item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id, // Pakai ID asli dari DB Product
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);
            }

            // 5. KOSONGKAN KERANJANG DI DATABASE (Update JSON jadi kosong)
            $cartData->items = [];
            $cartData->save();
        });

        // Ambil Order terakhir user ini untuk redirect ke invoice
        $lastOrder = Order::where('user_id', Auth::id())->latest()->first();

        return redirect()->route('invoice', $lastOrder->id);
    }

    // CETAK INVOICE (Tetap sama)
    public function invoice($id)
    {
        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        $pdf = Pdf::loadView('pdf.invoice', compact('order'));
        return $pdf->stream('invoice.pdf');
    }
}