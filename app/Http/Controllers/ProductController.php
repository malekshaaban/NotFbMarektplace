<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        $categories = [
            ['id' => 1, 'name' => 'Education'],
            ['id' => 2, 'name' => 'Development'],
            ['id' => 3, 'name' => 'Design'],
            ['id' => 4, 'name' => 'Business'],
            ['id' => 5, 'name' => 'Marketing'],
            ['id' => 6, 'name' => 'Other'],
        ];

        return view('products.create', compact('categories'));
    }

    // Store product
    public function store(Request $request)
{
    $categoriesMap = [
        1 => 'Education', 2 => 'Development', 3 => 'Design',
        4 => 'Business', 5 => 'Marketing', 6 => 'Other'
    ];

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category' => 'required|integer',
        'in_stock' => 'required|boolean',
        'image' => 'nullable|image|max:2048',
        'tags' => 'nullable|string',
        'is_digital' => 'nullable|boolean',
    ]);

    $validated['category'] = $categoriesMap[$validated['category']] ?? 'Other';

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('products', 'public');
    }

    $validated['is_digital'] = $request->has('is_digital') ? 1 : 0;

    // ✅ Ensure a user exists for dev/testing
    $userId = \App\Models\User::first()?->id;
    if (!$userId) {
        // Create a dummy user dynamically
        $dummyUser = \App\Models\User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'), // just for dev
        ]);
        $userId = $dummyUser->id;
    }
    $validated['user_id'] = $userId;

    Product::create($validated);

    return redirect()->route('products.index')->with('success', 'Product created successfully!');
}

}
