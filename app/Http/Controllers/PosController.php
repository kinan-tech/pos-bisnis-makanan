<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('status', 'active');
        }])->orderBy('name')->get();

        $query = Product::with('category')->where('status', 'active');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->orderByDesc('created_at')->get();

        return view('pos.index', compact('categories', 'products'));
    }
}
