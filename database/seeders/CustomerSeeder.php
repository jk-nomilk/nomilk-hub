<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $customers = [
            ['name' => 'Mikkel Fredslund', 'email' => 'mikkel@fredslund.dk', 'phone' => '+45 20 12 34 56', 'company' => 'Fredslund ApS'],
            ['name' => 'Sofie Lundgaard', 'email' => 'sofie@pley.gg', 'phone' => '+45 30 45 67 89', 'company' => 'Pley Studios'],
            ['name' => 'Anders Vestergaard', 'email' => 'anders@devhub.io', 'phone' => null, 'company' => 'DevHub IO'],
            ['name' => 'Camilla Skov', 'email' => 'camilla@buildstack.app', 'phone' => '+45 22 33 44 55', 'company' => 'Buildstack'],
            ['name' => 'Rasmus Holm', 'email' => 'rasmus@frontendlab.com', 'phone' => null, 'company' => 'Frontendlab'],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                [...$customer, 'user_id' => $user->id]
            );
        }
    }
}
