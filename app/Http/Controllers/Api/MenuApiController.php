<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MenuApiController extends Controller
{
    /**
     * List all active categories.
     */
    public function categories(): JsonResponse
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_available', true);
            }])
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'description', 'image', 'sort_order']);

        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    }

    /**
     * Filter & search menu products.
     */
    public function products(Request $request): JsonResponse
    {
        $query = Product::where('is_available', true)->with('category:id,name,slug');

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)->orWhere('id', $request->category);
            });
        }

        // Search filter (sanitized)
        if ($request->filled('search')) {
            $term = strip_tags(trim($request->search));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%");
            });
        }

        // Type filter (veg/non_veg)
        if ($request->filled('type') && in_array($request->type, ['veg', 'non_veg', 'vegan'])) {
            $query->where('type', $request->type);
        }

        // Best seller filter
        if ($request->boolean('bestseller')) {
            $query->where('is_bestseller', true);
        }

        // Featured filter
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // Sorting
        $sort = $request->get('sort', 'popular');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderByDesc('is_bestseller')->orderByDesc('is_featured')->orderBy('name');
        }

        $perPage = min((int) $request->get('per_page', 12), 50);
        $products = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    /**
     * Show single product details.
     */
    public function show(string $slugOrId): JsonResponse
    {
        $product = Product::where('slug', $slugOrId)
            ->orWhere('id', $slugOrId)
            ->with(['category:id,name,slug', 'images'])
            ->first();

        if (!$product || !$product->is_available) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found or currently unavailable'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $product
        ]);
    }
}
