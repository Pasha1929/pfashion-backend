<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return response()->json([
        'success' => true,
        'message' => 'List of products',
        'data' => Product::all()
    ]);
}

/**
 * Store a newly created resource in storage.
 */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|integer',
        'stock' => 'required|integer',
        'description' => 'nullable|string',
    ]);

    $product = Product::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Product created',
        'data' => $product
    ], 201);
}


    /**
     * Display the specified resource.
     */
    public function show($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $product
    ]);
}

    public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $product->update($request->all());

    return response()->json([
        'success' => true,
        'message' => 'Product updated',
        'data' => $product
    ]);
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted'
    ]);
}

}
