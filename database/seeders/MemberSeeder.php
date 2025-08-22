<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '0788888888',
            'membership_type' => 'Monthly',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
        ]);

        Member::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '0799999999',
            'membership_type' => 'Annual',
            'start_date' => now(),
            'end_date' => now()->addYear(),
        ]);
    }
}
