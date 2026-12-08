<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  use WithoutModelEvents;

  /**
   * Seed the application's database.
   */
  public function run(): void
  {

    $this->call(ProductSeeder::class);

    User::firstOrCreate(
      ['email' => 'demo@volt.test'],
      ['name' => 'Demo User', 'password' => 'password']
    );
  }
}
