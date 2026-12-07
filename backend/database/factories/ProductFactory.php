<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
  /**
   * Define the model's default state.
   *
   * @return array<string, mixed>
   */
  public function definition(): array
  {
    $name = fake()->unique()->words(2, true);

    return [
      'slug' => Str::slug($name),
      'name' => Str::title($name),
      'category' => fake()->randomElement(['audio', 'workspace']),
      'description' => fake()->sentence(18),
      'price_cents' => fake()->numberBetween(5000, 30000),
      'image_url' => 'https://example.test/image.jpg',
      'gallery' => ['https://example.test/image.jpg'],
      'local_image_url' => '/images/products/placeholder-1.svg',
      'local_gallery' => ['/images/products/placeholder-1.svg'],
      'colors' => [
        ['name' => 'Charcoal', 'hex' => '#1a1a1a'],
        ['name' => 'Silver', 'hex' => '#c0c0c0'],
      ],
      'features' => [
        ['title' => '40 hours', 'text' => 'All-day battery life'],
      ],
    ];
  }
}
