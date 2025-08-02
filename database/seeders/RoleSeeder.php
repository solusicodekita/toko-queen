<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $customerRole = Role::create(['name' => 'customer']);

        // Get all permissions
        $permissions = Permission::all();

        // Assign all permissions to admin role
        $adminRole->syncPermissions($permissions);

        // Assign specific permissions to customer role
        $customerPermissions = Permission::whereIn('name', [
            'dashboard-list',
            'history-list'
        ])->get();
        
        $customerRole->syncPermissions($customerPermissions);
    }
}
