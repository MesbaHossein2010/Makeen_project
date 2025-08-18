<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // create admin@example.com
        User::factory()->admin()->create();    // create admin@example.com
        User::factory()->count(10)->create();  // regular users
    }
}
