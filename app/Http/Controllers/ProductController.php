<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        $products = Product::where('user_id', auth()->id())->get();
       return view('products.index', compact('products'));
    }

    // API: ambil data product (untuk frontend)
    public function apiIndex() {
        return response()->json(
            Product::select('id','user_id','name','description','price','stock','image','event_date','event_time','location','latitude','longitude')
            ->get()
            );
    }


    public function create() {
        return view('products.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|min:3|max:100',
            'description' => 'nullable|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('storage/products'), $filename);
        $validated['image'] = 'products/' . $filename;
    }

    $validated['user_id'] = auth()->id();
    Product::create($validated);
    return redirect()->route('products.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function show($id) {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id) {
        $product = Product::where('user_id', auth()->id())
                  ->findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id) {
        $product = Product::where('user_id', auth()->id())
                  ->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|min:3|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|max:255',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'event_date' => 'nullable|date',
            'event_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {

            if ($product->image && file_exists(public_path('storage/' .$product->image))) {
                unlink(public_path('storage/' .$product->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            $destinaton = public_path('storage/products');
            if (!file_exists($destinaton)) {
                mkdir($destinaton, 0755, true);
            }
            $file->move($destinaton, $filename);
            $validated['image'] = 'products/' . $filename;
        }

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy($id) {
        $product = Product::where('user_id', auth()->id())
                  ->findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Event berhasil dihapus.');
    }
}
