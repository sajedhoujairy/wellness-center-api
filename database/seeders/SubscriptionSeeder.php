<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
        public function run(): void
    {
        Subscription::create([
            'member_id' => 1,
            'type' => 'yearly',
            'start_date' => now(),
            'end_date' => now()->addYear(),
            'status' => 'active',
        ]);

        Subscription::create([
            'member_id' => 2,
            'type' => 'monthly',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'status' => 'active',
        ]);
    }
   
}
