<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }
    // --- ADD THE TWO METHODS BELOW ---

    /**
     * Display the page with all products.
     */
    public function viewProducts()
    {
        // The initial data load will be handled by AJAX, so we just show the page.
        return view('admin.view');
    }

    /**
     * Fetch products for the live search (replaces fetch.php).
     */
    public function fetchProducts(Request $request)
    {
        $query = $request->get('query', '');

        $products = Product::where('model_number', 'LIKE', "%{$query}%")
                            ->orWhere('designer_brand', 'LIKE', "%{$query}%")
                            ->orWhere('code', 'LIKE', "%{$query}%")
                            ->orderBy('id', 'desc')
                            ->get();
        
        // Return a partial view with just the table rows
        return view('admin.partials._product_rows', compact('products'));
    }
    /**
     * Show the form for editing the specified product.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function edit(Product $product)
    {
        // Laravel's Route Model Binding automatically finds the product by its ID
        // or throws a 404 error if not found.
        return view('admin.edit', compact('product'));
    }

    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        // 1. Validate the form data
        $validatedData = $request->validate([
            // We ensure the code is unique, but ignore the current product's own code
            'code' => 'required|string|max:255|unique:products,code,' . $product->id,
            'designer_brand' => 'required|string|max:255',
            'model_number' => 'required|string|max:255',
            'country_of_origin' => 'required|string|max:255',
            'manufactured_in' => 'required|string|max:255',
        ]);

        // 2. Update the product with the validated data
        $product->update($validatedData);

        // 3. Redirect back to the view page with a success "flash" message
        return redirect()->route('admin.view')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product $product)
    {
        // Laravel's Route Model Binding finds the product automatically.
        // We just need to delete it.
        $product->delete();

        // Redirect back to the view page with a success message.
        return redirect()->route('admin.view')->with('success', 'Product deleted successfully!');
    }


    /**
 * Show the form for adding a new product.
 */
public function showAddForm()
{
    return view('admin.add');
}

/**
 * Store a newly created product in the database.
 */
public function storeProduct(Request $request)
{
    // 1. Validate the incoming request data
    $validatedData = $request->validate([
        'code' => 'required|string|max:255|unique:products,code',
        'designer_brand' => 'required|string|max:255',
        'model_number' => 'required|string|max:255',
        'country_of_origin' => 'required|string|max:255',
        'manufactured_in' => 'required|string|max:255',
    ]);

    // 2. Create the product using Mass Assignment
    Product::create($validatedData);

    // 3. Redirect back to the view page with a success message
    // Note: We will need to display this message on the view page later.
    return redirect()->route('admin.view')->with('success', 'Product added successfully!');
}
}
