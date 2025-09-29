<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Session;

class SessionSeeder extends Seeder
{
    public function run(): void
    {
        Session::create([
            'member_id' => 1,
            'coach_id' => 1,
            'session_type' => 'Personal Training',
            'date' => now()->addDays(2),
            'time' => '10:00:00',
            'status' => 'scheduled',
        ]);

        Session::create([
            'member_id' => 2,
            'coach_id' => 2,
            'session_type' => 'Yoga',
            'date' => now()->addDays(3),
            'time' => '08:30:00',
            'status' => 'scheduled',
        ]);
    }
}
