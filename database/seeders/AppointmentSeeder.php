<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SpaAppointment;

class SpaAppointmentSeeder extends Seeder
{
    public function run(): void
    {
        SpaAppointment::create([
            'member_id' => 1,
            'service_type' => 'Massage',
            'date' => now()->addDays(5),
            'time' => '15:00:00',
            'status' => 'scheduled',
        ]);

        SpaAppointment::create([
            'member_id' => 2,
            'service_type' => 'Facial',
            'date' => now()->addDays(6),
            'time' => '14:00:00',
            'status' => 'scheduled',
        ]);
    }
}
