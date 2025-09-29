<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;   // Import your Member model
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'), // hash for security
            'phone' => '1234567890',
            'date_of_birth' => '1990-05-15',
            'membership_start' => now(),
            'membership_end' => now()->addYear(),
        ]);

        Member::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'phone' => '0987654321',
            'date_of_birth' => '1988-08-22',
            'membership_start' => now(),
            'membership_end' => now()->addMonths(6),
        ]);
    }
}

