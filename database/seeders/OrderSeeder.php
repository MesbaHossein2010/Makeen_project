<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (!User::exists()) {
            User::factory()->count(3)->create();
        }

        $userIds = User::query()->pluck('id');

        Order::factory()
            ->count(20)
            ->create()
            ->each(fn ($order) => $order->user_id = $userIds->random())
            ->each(fn ($order) => $order->save());
    }
}
