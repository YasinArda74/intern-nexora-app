<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Create the application roles and a demo admin account (admin@nexora.test / password).
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $adminRole = Role::findOrCreate('admin');
        Role::findOrCreate('seller');

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@nexora.test'],
            User::factory()->make([
                'first_name' => 'Admin',
                'last_name' => 'Nexora',
                'username' => 'admin',
            ])->only(['first_name', 'last_name', 'username', 'gender', 'is_active']) + ['password' => 'password'],
        );

        if (! $admin->hasVerifiedEmail()) {
            $admin->markEmailAsVerified();
        }

        $admin->assignRole($adminRole);
    }
}
