<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        $users = [
            [
                'name' => 'Admin WillGarage',
                'email' => 'admin@willgarage.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'phone' => '081200000001',
            ],
            [
                'name' => 'Service Advisor WillGarage',
                'email' => 'advisor@willgarage.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SERVICE_ADVISOR,
                'phone' => '081200000002',
            ],
            [
                'name' => 'Mekanik WillGarage',
                'email' => 'mechanic@willgarage.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MECHANIC,
                'phone' => '081200000003',
            ],
            [
                'name' => 'Customer WillGarage',
                'email' => 'customer@willgarage.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '081200000004',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
