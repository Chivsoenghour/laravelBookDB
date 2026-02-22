<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductControler extends Controller
{

    public function index()
    {
        $products = product::all();
        return view('product.index', compact('products'));
    }
    //function create
    public function create()
    {
        $products = product::all();
        return view('product.create', compact('products'));
    }
    //function store
    public function store(Request $request)
    {
        //validate data
        $request->validate([
            'pro_name' => 'required|string|max:120',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);
        //store data
        product::create([
            'pro_name' => $request->pro_name,
            'price' => $request->price,
            'qty' => $request->qty,
            'stock' => $request->stock,
        ]);
        //redirect to index
        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }
    // ក្នុង ProductController.php
    public function show($id) // ប្តូរពី view() ទៅ show()
    {
        $product = Product::findOrFail($id);
        return view('product.view', compact('product'));
    }

    public function edit(product $product)
    {
        return view('product.edit', compact('product'));
    }
    public function update(Request $request, product $product)
    {
        // Validate the incoming request data
        $request->validate([
            'pro_name' => 'required|string|max:120',
            'price' => 'required|numeric',
            'qty' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        // Update the product with the validated data
        $product->update([
            'pro_name' => $request->pro_name,
            'price' => $request->price,
            'qty' => $request->qty,
            'stock' => $request->stock,
        ]);

        // Redirect to the product index page with a success message
        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    // public function destroy(product $product)
    public function destroy(product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }
}
