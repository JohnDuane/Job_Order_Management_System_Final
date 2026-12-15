<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['John', 'Admin', 'admin@gmail.com', 'admin'],
            ['Mark', 'Supervisor', 'supervisor@gmail.com', 'supervisor'],
            ['Leah', 'Santos', 'supervisor2@example.com', 'supervisor'],
            ['Pedro', 'Mechanic', 'mechanic@gmail.com', 'mechanic'],
            ['Rafael', 'Garcia', 'mechanic2@example.com', 'mechanic'],
            ['Luis', 'Navarro', 'mechanic3@example.com', 'mechanic'],
            ['Carlo', 'Ramos', 'mechanic4@example.com', 'mechanic'],
            ['Paolo', 'Reyes', 'mechanic5@example.com', 'mechanic'],
            ['Miguel', 'Lim', 'mechanic6@example.com', 'mechanic'],
            ['Andrea', 'Castro', 'mechanic7@example.com', 'mechanic'],
        ];

        foreach ($users as [$firstName, $lastName, $email, $role]) {
            User::firstOrCreate(['email' => $email], [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'name' => $firstName.' '.$lastName,
                'role' => $role,
                'password' => '03132006',
            ]);
        }
    }
}
