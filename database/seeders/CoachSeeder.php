<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        Coach::create([
            'name' => 'Mike Johnson',
            'specialty' => 'Personal Training',
            'email' => 'mike@wellness.com',
            'phone' => '111222333',
            'hire_date' => '2022-01-10',
        ]);

        Coach::create([
            'name' => 'Sara Lee',
            'specialty' => 'Yoga Instructor',
            'email' => 'sara@wellness.com',
            'phone' => '444555666',
            'hire_date' => '2023-03-15',
        ]);
}
}