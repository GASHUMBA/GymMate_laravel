<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        Payment::create([
            'member_id' => 1, // John Doe
            'amount' => 20000,
            'payment_date' => now(),
            'method' => 'Cash',
        ]);

        Payment::create([
            'member_id' => 2, // Jane Smith
            'amount' => 150000,
            'payment_date' => now(),
            'method' => 'Mobile Money',
        ]);
    }
}
