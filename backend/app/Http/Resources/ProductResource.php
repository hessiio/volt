<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductResource extends JsonResource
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
      'slug' => $this->slug,
      'name' => $this->name,
      'category' => $this->category,
      'description' => $this->description,
      'price_cents' => $this->price_cents,
      'image_url' => $this->image_url,
      'gallery' => $this->gallery,
      'local_image_url' => $this->local_image_url,
      'local_gallery' => $this->local_gallery,
      'colors' => $this->colors,
      'features' => $this->features,
    ];
  }
}
