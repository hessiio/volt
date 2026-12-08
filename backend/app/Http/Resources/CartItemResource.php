<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin CartItem
 */
class CartItemResource extends JsonResource
{
  /**
   * Transform the resource into an array.
   *
   * @return array<string, mixed>
   */
  public function toArray(Request $request): array
  {
    return [
      'id' => $this->id,
      'color' => $this->color,
      'quantity' => $this->quantity,
      'line_total_cents' => $this->quantity * $this->product->price_cents,
      'product' => new ProductResource($this->product)
    ];
  }
}
