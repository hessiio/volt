<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
  public function store(Request $request): JsonResponse
  {
    $user = $request->user();

    $order = DB::transaction(function () use ($user): ?Order {
      $items = $user->cartItems()
        ->with('product')
        ->orderBy('id')
        ->lockForUpdate()
        ->get();

      if ($items->isEmpty()) {
        return null;
      }

      $order = $user->orders()->create([
        'total_cents' => $items->sum(
          fn(CartItem $item) =>
          $item->quantity * $item->product->price_cents
        ),
      ]);

      $order->items()->createMany(
        $items->map(fn(CartItem $item) => [
          'product_id' => $item->product_id,
          'name' => $item->product->name,
          'color' => $item->color,
          'unit_price_cents' => $item->product->price_cents,
          'quantity' => $item->quantity,
        ])->all()
      );

      $user->cartItems()
        ->whereKey($items->modelKeys())
        ->delete();

      return $order;
    });

    if ($order === null) {
      return response()->json([
        'message' => 'Your bag is empty.',
      ], 422);
    }

    return response()->json([
      'data' => [
        'id' => $order->id,
        'total_cents' => $order->total_cents,
      ],
    ], 201);
  }
}
