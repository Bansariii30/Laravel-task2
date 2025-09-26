<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\Plan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Seed default roles
        foreach (['Admin', 'User', 'Seller'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Optionally create an admin user
        // $admin = \App\Models\User::firstOrCreate(
        //     ['email' => 'admin@example.com'],
        //     [
        //         'name' => 'Admin',
        //         'password' => bcrypt('password'),
        //     ]
        // );
        // $admin->assignRole('Admin');

        // Seed default plans
        $plans = [
            ['name' => 'Basic', 'interval' => 'monthly', 'price' => 10, 'product_limit' => 50],
            ['name' => 'Basic', 'interval' => 'yearly', 'price' => 50, 'product_limit' => 50],
            ['name' => 'Gold', 'interval' => 'monthly', 'price' => 20, 'product_limit' => 100],
            ['name' => 'Gold', 'interval' => 'yearly', 'price' => 70, 'product_limit' => 100],
            ['name' => 'Premium', 'interval' => 'monthly', 'price' => 40, 'product_limit' => null],
            ['name' => 'Premium', 'interval' => 'yearly', 'price' => 90, 'product_limit' => null],
        ];
        foreach ($plans as $p) {
            Plan::firstOrCreate(
                ['name' => $p['name'], 'interval' => $p['interval']],
                ['price' => $p['price'], 'product_limit' => $p['product_limit'], 'is_active' => true]
            );
        }
    }
}
