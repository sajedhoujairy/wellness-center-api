<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::create([
            'member_id' => 1,
            'amount' => 500.00,
            'payment_date' => now(),
            'payment_method' => 'Credit Card',
            'description' => 'Yearly membership payment',
        ]);

        Payment::create([
            'member_id' => 2,
            'amount' => 50.00,
            'payment_date' => now(),
            'payment_method' => 'Cash',
            'description' => 'Monthly membership payment',
        ]);
    }
}
