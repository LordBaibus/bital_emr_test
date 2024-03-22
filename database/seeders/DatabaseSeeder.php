<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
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
                $superAdminRole = \App\Models\Users\Role::create($superAdminDetails);
            } else {
                $adminRole = \App\Models\Users\Role::create($adminDetails);
            }
        }

        $superAdmin = \App\Models\Users\User::make([
            'username' => 'superadmin',
            'email' => 'superadmin@email.com',
            'password' => Hash::make('password')
        ]);
        $superAdmin->role()->associate($superAdminRole);
        $superAdmin->save();

        $admin = \App\Models\Users\User::make([
            'username' => 'admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('password')
        ]);
        $admin->role()->associate($adminRole);
        $admin->save();

        include_once(base_path() . '/database/icd10_codes.php');

        $values = [];

        foreach($icd10Codes as $item) {
            $values[] = [
                'code' => $item['code'],
                'description' => $item['description']
            ];
        }

        $valuesToInsert = collect($values);

        $chunks = $valuesToInsert->chunk(1000);

        foreach($chunks as $chunk) {
            DB::table('icd10_codes')->insert($chunk->toArray());
        }
    }
}
