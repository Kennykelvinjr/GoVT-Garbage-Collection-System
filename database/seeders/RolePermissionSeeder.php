<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $govAdminRole = Role::firstOrCreate(['slug' => 'government_admin'], ['name' => 'Government Admin']);
        $companyAdminRole = Role::firstOrCreate(['slug' => 'company_admin'], ['name' => 'Company Admin']);
        $collectorRole = Role::firstOrCreate(['slug' => 'collector'], ['name' => 'Collector']);
        $superAdminRole = Role::firstOrCreate(['slug' => 'super_admin'], ['name' => 'Super Admin']);

        // Create Permissions
        $permissions = [
            'view_government_dashboard',
            'view_reports',
            'manage_companies',
            'manage_wards',
            'manage_streets',
            
            'view_company_dashboard',
            'manage_households',
            'manage_collections',
            'record_payment',
            
            'view_collector_tasks',
            'mark_collection_complete',
        ];

        foreach ($permissions as $slug) {
            Permission::firstOrCreate(['slug' => $slug], ['name' => ucwords(str_replace('_', ' ', $slug))]);
        }

        // Assign Permissions to Roles
        
        // Super Admin gets ALL permissions
        $allPermissions = Permission::all();
        $superAdminRole->permissions()->sync($allPermissions);

        // Government Admin
        $govPermissions = Permission::whereIn('slug', [
            'view_government_dashboard',
            'view_reports',
            'manage_companies',
            'manage_wards',
            'manage_streets',
        ])->get();
        $govAdminRole->permissions()->attach($govPermissions);

        // Company Admin
        $companyPermissions = Permission::whereIn('slug', [
            'view_company_dashboard',
            'manage_households',
            'manage_collections',
            'record_payment',
            'view_reports', // Maybe limited reports
        ])->get();
        $companyAdminRole->permissions()->attach($companyPermissions);

        // Collector
        $collectorPermissions = Permission::whereIn('slug', [
            'view_collector_tasks',
            'mark_collection_complete',
        ])->get();
        $collectorRole->permissions()->attach($collectorPermissions);
    }
}
