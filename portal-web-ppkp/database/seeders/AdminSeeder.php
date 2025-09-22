<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@rsudpasarminggu.com',
            'password' => \Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        \App\Models\Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => \Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
