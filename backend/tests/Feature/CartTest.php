<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
  use RefreshDatabase;

  private User $user;

  private string $token;

  protected function setUp(): void
  {
    parent::setUp();

    $this->user = User::factory()->create();
    $this->token = $this->user->createToken('spa')->plainTextToken;
  }

  public function test_guests_cannot_use_the_cart(): void
  {
    $this->getJson('/api/cart')->assertUnauthorized();
    $this->postJson('/api/cart', [])->assertUnauthorized();
  }

  public function test_user_can_add_a_product_and_quantities_merge(): void
  {
    $product = Product::factory()->create(['price_cents' => 10000]);
    $payload = ['product_id' => $product->id, 'color' => 'Charcoal', 'quantity' => 2];

    $this->withToken($this->token)->postJson('/api/cart', $payload)
      ->assertCreated()
      ->assertJsonPath('meta.count', 2);

    $this->withToken($this->token)->postJson('/api/cart', $payload)
      ->assertJsonPath('meta.count', 4)
      ->assertJsonPath('meta.total_cents', 40000)
      ->assertJsonCount(1, 'data');
  }

  public function test_color_must_belong_to_the_product(): void
  {
    $product = Product::factory()->create();

    $this->withToken($this->token)
      ->postJson('/api/cart', ['product_id' => $product->id, 'color' => 'Hot Pink', 'quantity' => 1])
      ->assertUnprocessable()
      ->assertJsonValidationErrors('color');
  }

  public function test_user_can_update_and_remove_items(): void
  {
    $item = CartItem::create([
      'user_id' => $this->user->id,
      'product_id' => Product::factory()->create(['price_cents' => 5000])->id,
      'color' => 'Silver',
      'quantity' => 1,
    ]);

    $this->withToken($this->token)->patchJson("/api/cart/{$item->id}", ['quantity' => 3])
      ->assertOk()
      ->assertJsonPath('meta.total_cents', 15000);

    $this->withToken($this->token)->deleteJson("/api/cart/{$item->id}")
      ->assertOk()
      ->assertJsonPath('meta.count', 0);
  }

  public function test_user_cannot_touch_another_users_cart_item(): void
  {
    $other = User::factory()->create();
    $item = CartItem::create([
      'user_id' => $other->id,
      'product_id' => Product::factory()->create()->id,
      'color' => 'Charcoal',
      'quantity' => 1,
    ]);

    $this->withToken($this->token)->patchJson("/api/cart/{$item->id}", ['quantity' => 2])->assertNotFound();
    $this->withToken($this->token)->deleteJson("/api/cart/{$item->id}")->assertNotFound();
  }

  public function test_checkout_creates_an_order_and_empties_the_cart(): void
  {
    $product = Product::factory()->create(['price_cents' => 7900]);
    CartItem::create(['user_id' => $this->user->id, 'product_id' => $product->id, 'color' => 'Charcoal', 'quantity' => 2]);

    $this->withToken($this->token)->postJson('/api/checkout')
      ->assertCreated()
      ->assertJsonPath('data.total_cents', 15800);

    $this->assertDatabaseCount('orders', 1);
    $this->assertDatabaseCount('order_items', 1);
    $this->assertDatabaseCount('cart_items', 0);
  }

  public function test_checkout_rejects_an_empty_cart(): void
  {
    $this->withToken($this->token)->postJson('/api/checkout')->assertUnprocessable();
  }

  public function test_a_repeated_checkout_does_not_create_a_second_order(): void
  {
    $product = Product::factory()->create(['price_cents' => 7900]);
    CartItem::create([
      'user_id' => $this->user->id,
      'product_id' => $product->id,
      'color' => 'Charcoal',
      'quantity' => 1,
    ]);

    $this->withToken($this->token)->postJson('/api/checkout')->assertCreated();
    $this->withToken($this->token)->postJson('/api/checkout')->assertUnprocessable();

    $this->assertDatabaseCount('orders', 1);
  }
}
