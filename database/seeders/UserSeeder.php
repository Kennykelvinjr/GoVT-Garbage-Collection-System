<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@system.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        if ($superAdminRole) {
            $superAdmin->roles()->syncWithoutDetaching([$superAdminRole->id]);
        }

        // Government Admin
        $govUser = User::firstOrCreate(
            ['email' => 'admin@gov.com'],
            [
                'name' => 'Government Admin',
                'password' => Hash::make('password'),
            ]
        );
        $govRole = Role::where('slug', 'government_admin')->first();
        $govUser->roles()->syncWithoutDetaching([$govRole->id]);

        // Company
        $company = Company::firstOrCreate(
            ['email' => 'info@cleancity.com'],
            ['name' => 'Clean City Ltd']
        );

        // Company Admin
        $companyUser = User::firstOrCreate(
            ['email' => 'admin@company.com'],
            [
                'name' => 'Company Admin',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
            ]
        );
        $companyRole = Role::where('slug', 'company_admin')->first();
        $companyUser->roles()->syncWithoutDetaching([$companyRole->id]);

        // Collector
        $collectorUser = User::firstOrCreate(
            ['email' => 'collector@company.com'],
            [
                'name' => 'John Collector',
                'password' => Hash::make('password'),
                'company_id' => $company->id,
            ]
        );
        $collectorRole = Role::where('slug', 'collector')->first();
        $collectorUser->roles()->syncWithoutDetaching([$collectorRole->id]);
    }
}
