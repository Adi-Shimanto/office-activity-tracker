<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['employee_id' => 'ADMIN001'],
            [
                'name' => 'Admin User',
                'email' => 'shimanto@gmail.com',
                'password' => Hash::make('admin007'),
                'role' => 'admin',
            ]
        );
    }
}
