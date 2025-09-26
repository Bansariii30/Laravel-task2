<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()->with('seller');
        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        if (!$request->user()->hasRole('Admin')) {
            $query->where('status', 1);
        }
        $products = $query->paginate(20);
        if ($request->query('format') === 'json' || $request->wantsJson()) {
            return response()->json($products);
        }
        return view('products.index', compact('products'));
    }

    public function create(Request $request)
    {
        return view('products.create');
    }

    public function show(Product $product)
    {
        $product->load('seller');
        if (request()->wantsJson()) {
            return response()->json($product);
        }
        return view('products.show', compact('product'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'special_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
            'seller_id' => 'nullable|exists:users,id',
        ]);
        $sellerId = $user->hasRole('Admin') ? ($data['seller_id'] ?? $user->id) : $user->id;

        if (!$user->hasRole('Admin')) {
            $count = Product::where('seller_id', $sellerId)->count();
            $activeSub = $user->subscriptions()->latest()->first();
            $planLimit = optional(optional($activeSub)->plan)->product_limit;
            if ($planLimit !== null && $count >= $planLimit) {
                return response()->json(['message' => 'Product limit reached. Please upgrade plan.'], 403);
            }
        }

        $product = Product::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'special_price' => $data['special_price'] ?? null,
            'description' => $data['description'] ?? null,
            'status' => (int) $data['status'],
            'seller_id' => $sellerId,
        ]);
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Product created', 'product' => $product]);
        }
        return redirect()->route('products.index')->with('status', 'Product created');
    }

    public function edit(Request $request, Product $product)
    {
        $user = $request->user();
        if (!$user->hasRole('Admin') && $product->seller_id !== $user->id) {
            abort(403);
        }
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $user = $request->user();
        if (!$user->hasRole('Admin') && $product->seller_id !== $user->id) {
            abort(403);
        }
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'price' => 'nullable|numeric|min:0',
            'special_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'nullable|in:0,1',
        ]);
        $product->update($data);
        return response()->json(['message' => 'Product updated', 'product' => $product]);
    }

    public function destroy(Request $request, Product $product)
    {
        $user = $request->user();
        if (!$user->hasRole('Admin') && $product->seller_id !== $user->id) {
            abort(403);
        }
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }
}


