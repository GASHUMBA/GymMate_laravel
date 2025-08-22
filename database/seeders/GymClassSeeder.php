<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GymClass;

class GymClassSeeder extends Seeder
{
    public function run(): void
    {
        GymClass::create([
            'name' => 'Yoga',
            'description' => 'A relaxing yoga class for beginners.',
            'schedule' => 'Monday & Wednesday 7:00 AM',
            'instructor' => 'Coach Alice',
        ]);

        GymClass::create([
            'name' => 'HIIT',
            'description' => 'High intensity interval training.',
            'schedule' => 'Tuesday & Thursday 6:00 PM',
            'instructor' => 'Coach Bob',
        ]);
    }
}
