<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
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

        $patient = \App\Models\Patients\Patient::create([
            'first_name' => 'Juan',
            'middle_name' => '',
            'last_name' => 'Dela Cruz',
            'birthdate' => '09/05/2000',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'height' => '',
            'weight' => '',
            'address' => 'San Fernando, Pampanga',
            'notes' => '',
            'mobile' => '09123456789',
            'telephone' => '',
            'type_of_transaction' => 'Cash',
            'referring_physician' => '',
            'primary_care_physician' => '',
            'referring_institution' => '',
            'guardian_address' => '',
            'guardian_name' => '',
            'relationship' => '',
            'occupation' => '',
            'company_name' => ''
        ]);

        $patient->documentCount()->create();

        $admin = \App\Models\Users\User::make([
            'username' => 'admin',
            'email' => 'admin@email.com',
            'password' => Hash::make('password')
        ]);
        $admin->role()->associate($adminRole);
        $admin->save();

        $admin->userDetail()->create([
            'first_name' => 'Admin',
            'middle_name' => '',
            'last_name' => 'Admin',
            'address' => '',
            'telephone' => '',
            'mobile' => '',
        ]);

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

        $data = [
            'stamp_information' => [
                'stamp_title' => 'Alvin G. Penafiel, MD, MHA, FPCP, FPCCP',
                'stamp_info' => 'Pulmonary Medicine and Critical Care',
                'prc_license' => 'N/A',
                'phic_accreditation' => 'N/A',
                'ptr' => 'N/A',
                's2' => 'N/A'
            ],
            'logo1_image' => '',
            'logo2_image' => '',
            'header_report' => [
                'header_title' => 'Alvin G. Penafiel, MD, MHA, FPCP, FPCCP',
                'header_sub' => 'Pulmonary Medicine and Critical Care'
            ]
        ];

        $filepath = base_path() . '/public/images/AlphamedLogo.png';
        $imageToSave = File::get($filepath);
        $mimeType = File::mimeType($filepath);
        $base64 = base64_encode($imageToSave);
        $data['logo1_image'] = 'data:'.$mimeType.';base64,'.$base64;
        $data['logo2_image'] = 'data:'.$mimeType.';base64,'.$base64;

        \App\Models\Setting::create($data);
    }
}
