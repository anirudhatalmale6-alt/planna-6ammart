<?php

namespace App\Http\Controllers;

use App\Models\GiftProduct;
use Illuminate\Http\Request;

class AdminGiftProductController extends Controller
{
    // List all products
    public function index()
    {
        $products = GiftProduct::latest()->get();
        return view('admin.gift-products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('admin.gift-products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:4096',
            'status' => 'required|string',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('gift-products', 'public');
        }
        GiftProduct::create($data);
        return redirect()->route('admin.gift-products.index')->with('success', 'Gift product added!');
    }

    // Show edit form
    public function edit($id)
    {
        $product = GiftProduct::findOrFail($id);
        return view('admin.gift-products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = GiftProduct::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:4096',
            'status' => 'required|string',
        ]);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('gift-products', 'public');
        }
        $product->update($data);
        return redirect()->route('admin.gift-products.index')->with('success', 'Gift product updated!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = GiftProduct::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.gift-products.index')->with('success', 'Gift product deleted.');
    }
}
