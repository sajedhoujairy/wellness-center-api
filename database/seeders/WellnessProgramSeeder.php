<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WellnessProgram;

class WellnessProgramSeeder extends Seeder
{
    public function run(): void
    {
        WellnessProgram::create([
            'name' => 'Weight Loss Program',
            'description' => '12-week program focused on fat loss and fitness.',
            'duration' => 12,
            'price' => 500.00,
        ]);

        WellnessProgram::create([
            'name' => 'Relaxation Program',
            'description' => '8-week program with yoga, meditation, and spa treatments.',
            'duration' => 8,
            'price' => 350.00,
        ]);
    }
}
