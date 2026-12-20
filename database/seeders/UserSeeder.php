<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Admin Simping Kaum', 'username' => 'adminsimping1903',
                'email' => 'adminsimping1903@gmail.com', 'password' => 'adminsimping1903!!', 'role' => 'admin',
            ],
            [
                'name' => 'Editor Simping Kaum', 'username' => 'editorsimping1903',
                'email' => 'editorsimping1903@gmail.com', 'password' => 'editorsimpingtehina1903!', 'role' => 'editor',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::firstOrNew(['email' => $account['email']]);
            $user->forceFill([
                'name' => $account['name'],
                'username' => $account['username'],
                'role' => $account['role'],
                'password' => Hash::make($account['password']),
            ])->save();
        }
    }
}
