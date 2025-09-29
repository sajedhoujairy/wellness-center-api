<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
   public function run(): void
    {
        $this->call([
            MemberSeeder::class,
            CoachSeeder::class,
            SubscriptionSeeder::class,
            SessionSeeder::class,
            SpaAppointmentSeeder::class,
            WellnessProgramSeeder::class,
            PaymentSeeder::class,
        ]);
    }
}
