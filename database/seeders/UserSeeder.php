<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Jason', 'email' => 'jason@gmail.com'],
            ['name' => 'Chris', 'email' => 'chris@gmail.com'],
            ['name' => 'Kevin', 'email' => 'kevin@gmail.com'],
        ];

        foreach ($users as $user) {
            if (!User::where('email', $user['email'])->exists()) {
                User::factory()->create($user);
            }
        }
    }
}