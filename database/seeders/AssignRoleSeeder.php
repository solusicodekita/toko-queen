<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AssignRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $customerRole = Role::where('name', 'customer')->first();

        if (!$adminRole || !$customerRole) {
            $this->command->error('Roles not found. Please run RoleSeeder first.');
            return;
        }

        // Get all users
        $users = User::all();

        foreach ($users as $user) {
            // If user doesn't have any role, assign admin role (for existing users)
            if (!$user->hasRole(['admin', 'customer'])) {
                $user->assignRole($adminRole);
                $this->command->info("Assigned admin role to user: {$user->email}");
            }
        }

        $this->command->info('Role assignment completed!');
    }
}
