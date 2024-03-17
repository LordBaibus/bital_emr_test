<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $empty = ['all'];

        $roles = ['Super Admin', 'Admin'];
        $superAdminDetails = [
            'name' => 'Super Admin',
            'description' => 'super admin',
            'permission' => $empty
        ];
        $adminDetails = [
            'name' => 'Admin',
            'description' => 'Can access all features.',
            'permission' => $empty
        ];

        foreach($roles as $role) {
            if($role === 'Super Admin') {
                $superAdminRole = \App\Models\Role::create($superAdminDetails);
            } else {
                $adminRole = \App\Models\Role::create($adminDetails);
            }
        }

        $superAdmin = \App\Models\User::make([
            'username' => 'superadmin',
            'email' => 'superadmin@email.com',
            'password' => Hash::make('password')
        ]);
        $superAdmin->role()->associate($superAdminRole);
        $superAdmin->save();

        $admin = \App\Models\User::make([
            'username' => 'admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('password')
        ]);
        $admin->role()->associate($adminRole);
        $admin->save();
    }
}
