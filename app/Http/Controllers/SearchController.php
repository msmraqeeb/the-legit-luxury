<?php
// app/Http/Controllers/SearchController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // <-- Import the Product model

class SearchController extends Controller
{
    /**
     * Display the search form homepage.
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Find the product by its serial code and display the result.
     */
    public function showResult(Request $request)
    {
        // Validate that the 'code' is present and is a string
        $validated = $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $serialCode = $validated['code'];

        // Use the Product model to find the first record where
        // the 'code' column matches the serial number.
        // This is secure and prevents SQL injection automatically.
        $product = Product::where('code', $serialCode)->first();

        // Pass the found product (or null if not found) and the original code to the view
        return view('result', [
            'product' => $product,
            'searchedCode' => $serialCode,
        ]);
    }
}