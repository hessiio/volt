<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
  public function index(Request $request): AnonymousResourceCollection
  {
    $validated = $request->validate([
      'category' => ['nullable', 'string', 'max:50'],
      'q' => ['nullable', 'string', 'max:100']
    ]);

    $products = Product::query()
      ->when($validated['category'] ?? null, fn($query, $category) => $query->where('category', $category))
      ->when($validated['q'] ?? null, function ($query, $term) {
        $like = '%' . addcslashes($term, '%_\\') . '%';

        $query->where(fn($q) => $q->where('name', 'ilike', $like)
          ->orWhere('description', 'ilike', $like));
      })
      ->orderBy('id')
      ->get();

    return ProductResource::collection($products);
  }

  public function show(Product $product): ProductResource
  {
    return new ProductResource($product);
  }
}
