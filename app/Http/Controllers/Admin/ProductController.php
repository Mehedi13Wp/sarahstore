<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function create()
    {
        return view('admin.product-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amazon_url' => 'required|url',
            'image_url' => 'required|url',
            'summary' => 'nullable|string',
            'feature_1' => 'nullable|string|max:255',
            'feature_2' => 'nullable|string|max:255',
            'feature_3' => 'nullable|string|max:255',
            'badge' => 'nullable|string|max:50',
            'display_order' => 'required|integer|min:1|max:8',
        ]);

        Product::create([
            'title' => $request->title,
            'amazon_url' => $request->amazon_url,
            'image_url' => $request->image_url,
            'summary' => $request->summary,
            'feature_1' => $request->feature_1,
            'feature_2' => $request->feature_2,
            'feature_3' => $request->feature_3,
            'badge' => $request->badge,
            'display_order' => $request->display_order,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Product saved successfully');
    }
}
