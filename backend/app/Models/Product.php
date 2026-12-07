<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
  'slug',
  'name',
  'category',
  'description',
  'price_cents',
  'image_url',
  'gallery',
  'local_image_url',
  'local_gallery',
  'colors',
  'features',
])]
class Product extends Model
{
  /** @use HasFactory<\Database\Factories\ProductFactory> */
  use HasFactory;

  protected function casts(): array
  {
    return [
      'price_cents' => 'integer',
      'gallery' => 'array',
      'local_gallery' => 'array',
      'colors' => 'array',
      'features' => 'array'
    ];
  }

  public function getRouteKeyName(): string
  {
    return 'slug';
  }
}
