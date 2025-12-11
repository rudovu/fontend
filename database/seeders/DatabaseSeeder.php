<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo category và product bằng factory
        Category::factory(5)->create();
        Product::factory(50)->create();

        // Tạo 2 role mặc định
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $roleUser  = Role::firstOrCreate(['name' => 'user']);

        // Tạo admin user
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        // Gán role admin cho user Admin
        $admin->roles()->attach($roleAdmin->id);
    }
}
