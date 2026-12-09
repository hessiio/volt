<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
  use RefreshDatabase;

  public function test_user_can_register_and_receives_a_token(): void
  {
    $response = $this->postJson('/api/register', [
      'name' => 'Ada Lovelace',
      'email' => 'ada@example.com',
      'password' => 'correct-horse',
    ]);

    $response->assertCreated()
      ->assertJsonPath('user.email', 'ada@example.com')
      ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token']);

    $this->assertDatabaseHas('users', ['email' => 'ada@example.com']);
  }

  public function test_registration_rejects_duplicate_email_and_short_password(): void
  {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->postJson('/api/register', [
      'name' => 'Someone',
      'email' => 'taken@example.com',
      'password' => 'short',
    ])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);
  }

  public function test_user_can_log_in_with_valid_credentials(): void
  {
    User::factory()->create(['email' => 'grace@example.com', 'password' => 'password']);

    $this->postJson('/api/login', ['email' => 'grace@example.com', 'password' => 'password'])
      ->assertOk()
      ->assertJsonStructure(['user', 'token']);
  }

  public function test_login_fails_with_wrong_password(): void
  {
    User::factory()->create(['email' => 'grace@example.com', 'password' => 'password']);

    $this->postJson('/api/login', ['email' => 'grace@example.com', 'password' => 'nope'])
      ->assertUnprocessable()
      ->assertJsonValidationErrors('email');
  }

  public function test_authenticated_user_can_fetch_profile_and_log_out(): void
  {
    $token = User::factory()->create()->createToken('spa')->plainTextToken;

    $this->withToken($token)->getJson('/api/user')->assertOk()->assertJsonStructure(['data' => ['id', 'email']]);

    $this->withToken($token)->postJson('/api/logout')->assertNoContent();

    $this->assertDatabaseCount('personal_access_tokens', 0);
  }

  public function test_profile_requires_authentication(): void
  {
    $this->getJson('/api/user')->assertUnauthorized();
  }
}
