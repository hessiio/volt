<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
  private const IMG = 'https://images.unsplash.com/photo-%s?q=80&w=%d&auto=format&fit=crop';

  private const LOCAL_EXTENSIONS = ['avif', 'webp', 'jpg', 'jpeg', 'png', 'svg'];

  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $colors = [
      ['name' => 'Charcoal', 'hex' => '#1a1a1a'],
      ['name' => 'Silver', 'hex' => '#c0c0c0'],
      ['name' => 'Midnight Blue', 'hex' => '#2b4c7e'],
    ];

    $products = [
      [
        'slug' => 'arc-headphones',
        'name' => 'Arc headphones',
        'category' => 'audio',
        'description' => 'A little less noise. A lot more you. Arc combines crisp, detailed sound with adaptive noise cancellation, so you can find your focus whenever the day demands.',
        'price_cents' => 24900,
        'photos' => ['1505740420928-5e560c06d30e', '1484704849700-f032a568e944'],
        'features' => [
          ['title' => '40 hours', 'text' => 'All-day battery life'],
          ['title' => 'Adaptive ANC', 'text' => 'Focus on what matters'],
          ['title' => '280 grams', 'text' => 'Lightweight comfort'],
          ['title' => 'Bluetooth 5.3', 'text' => 'Seamless connectivity'],
        ],
      ],
      [
        'slug' => 'pulse-speaker',
        'name' => 'Pulse speaker',
        'category' => 'audio',
        'description' => 'Room-filling sound in a pocketable shape. Pulse pairs deep, balanced bass with a clear midrange, and its water-resistant shell goes wherever the day does.',
        'price_cents' => 12900,
        'photos' => ['1608043152269-423dbba4e7e1'],
        'features' => [
          ['title' => '20 hours', 'text' => 'Play all weekend'],
          ['title' => 'IP67', 'text' => 'Water and dust resistant'],
          ['title' => '540 grams', 'text' => 'Easy to carry'],
          ['title' => 'Stereo pairing', 'text' => 'Link two for wider sound'],
        ],
      ],
      [
        'slug' => 'form-keyboard',
        'name' => 'Form keyboard',
        'category' => 'workspace',
        'description' => 'A low-profile mechanical keyboard with a satisfying, quiet typing feel. Form keeps your desk tidy and your hands comfortable through the longest workdays.',
        'price_cents' => 14900,
        'photos' => ['1595225476474-87563907a212'],
        'features' => [
          ['title' => '4 months', 'text' => 'Battery on a single charge'],
          ['title' => 'Hot-swap', 'text' => 'Change switches in seconds'],
          ['title' => '3 devices', 'text' => 'Switch with one tap'],
          ['title' => 'USB-C', 'text' => 'Wired or wireless'],
        ],
      ],
      [
        'slug' => 'glide-mouse',
        'name' => 'Glide mouse',
        'category' => 'workspace',
        'description' => 'Precise, light and effortlessly smooth. Glide tracks on nearly any surface and fits naturally in your hand for all-day comfort.',
        'price_cents' => 7900,
        'photos' => ['1527864550417-7fd91fc51a46'],
        'features' => [
          ['title' => '70 days', 'text' => 'Between charges'],
          ['title' => '8000 DPI', 'text' => 'Accurate on any surface'],
          ['title' => '85 grams', 'text' => 'Feather-light feel'],
          ['title' => 'Silent clicks', 'text' => 'Focus without the noise'],
        ],
      ],
    ];

    foreach ($products as $data) {
      $photos = $data['photos'];
      unset($data['photos']);

      Product::updateOrCreate(['slug' => $data['slug']], $data + [
        'image_url' => sprintf(self::IMG, $photos[0], 500),
        'gallery' => array_map(fn(string $id) => sprintf(self::IMG, $id, 1000), $photos),
        'local_image_url' => self::local($data['slug'], 1),
        'local_gallery' => array_map(fn(int $index) => self::local($data['slug'], $index + 1), array_keys($photos)),
        'colors' => $colors
      ]);
    }
  }

  /** Path of a bundled image, served from the frontend's public folder. */
  private static function local(string $slug, int $number): string
  {
    $directory = base_path('../frontend/public/images/products');

    foreach (self::LOCAL_EXTENSIONS as $extension) {
      if (is_file("{$directory}/{$slug}-{$number}.{$extension}")) {
        return "/images/products/{$slug}-{$number}.{$extension}";
      }
    }

    return "/images/products/{$slug}-{$number}.jpg";
  }
}
