<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartItemResource;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
  public function index(Request $request): JsonResponse
  {
    return $this->cart($request->user());
  }

  public function store(StoreCartItemRequest $request): JsonResponse
  {
    $user = $request->user();
    $data = $request->validated();

    $item = $user->cartItems()->firstOrNew([
      'product_id' => $data['product_id'],
      'color' => $data['color']
    ]);

    $item->quantity = min(99, ($item->quantity ?? 0) + $data['quantity']);
    $item->save();

    return $this->cart($user, 201);
  }

  public function update(UpdateCartItemRequest $request, int $cartItem): JsonResponse
  {
    $user = $request->user();

    $item = $user->cartItems()->findOrFail($cartItem);
    $item->update(['quantity' => $request->integer('quantity')]);

    return $this->cart($user);
  }

  public function destroy(Request $request, int $cartItem): JsonResponse
  {
    $user = $request->user();

    $user->cartItems()->findOrFail($cartItem)->delete();

    return $this->cart($user);
  }

  private function cart(User $user, int $status = 200): JsonResponse
  {
    $items = $user->cartItems()->with('product')->orderBy('id')->get();

    return response()->json([
      'data' => CartItemResource::collection($items)->resolve(),
      'meta' => [
        'count' => $items->sum('quantity'),
        'total_cents' => $items->sum(fn(CartItem $item) => $item->quantity * $item->product->price_cents)
      ]
    ], $status);
  }
}
