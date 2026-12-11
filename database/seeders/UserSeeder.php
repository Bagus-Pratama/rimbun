<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Admin Rimbun',  'email' => 'admin@rimbun.test',  'role' => 'admin'],
            ['name' => 'Staff Rimbun',  'email' => 'staff@rimbun.test',  'role' => 'staff'],
            ['name' => 'Member Rimbun', 'email' => 'member@rimbun.test', 'role' => 'member'],
        ];

        foreach ($accounts as $account) {
            User::forceCreate($account + ['password' => 'password']);
        }
    }
}
