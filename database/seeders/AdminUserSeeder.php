<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = 'admin@socialviralhub.com';
        
        $admin = \App\Models\User::where('email', $adminEmail)->first();
        
        if (!$admin) {
            \App\Models\User::create([
                'name' => 'Admin',
                'email' => $adminEmail,
                'password' => \Illuminate\Support\Facades\Hash::make('Admin123'),
                'role' => 'admin',
                'balance' => 0.00,
            ]);
        } else {
            $admin->password = \Illuminate\Support\Facades\Hash::make('Admin123');
            $admin->save();
        }
    }
}
