<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
  use RefreshDatabase;

  public function test_it_lists_products(): void
  {
    Product::factory()->count(3)->create();

    $this->getJson('/api/products')
      ->assertOk()
      ->assertJsonCount(3, 'data')
      ->assertJsonStructure(['data' => [['id', 'slug', 'name', 'description', 'price_cents', 'image_url', 'local_image_url', 'local_gallery', 'colors', 'features']]]);
  }

  public function test_it_filters_by_category_and_search_term(): void
  {
    Product::factory()->create(['name' => 'Arc headphones', 'slug' => 'arc', 'category' => 'audio']);
    Product::factory()->create(['name' => 'Form keyboard', 'slug' => 'form', 'category' => 'workspace']);

    $this->getJson('/api/products?category=audio')->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'arc');
    $this->getJson('/api/products?q=KEYBOARD')->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'form');
  }

  public function test_it_shows_a_product_by_slug(): void
  {
    Product::factory()->create(['slug' => 'arc-headphones', 'name' => 'Arc headphones']);

    $this->getJson('/api/products/arc-headphones')->assertOk()->assertJsonPath('data.name', 'Arc headphones');
  }

  public function test_unknown_product_returns_404(): void
  {
    $this->getJson('/api/products/missing')->assertNotFound();
  }
}
