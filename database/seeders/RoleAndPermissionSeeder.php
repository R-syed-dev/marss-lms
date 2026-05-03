<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage volunteers',
            'manage trainings',
            'manage modules',
            'manage forms',
            'manage certificates',
            'manage attendance',
            'view reports',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        Role::firstOrCreate(['name' => 'Volunteer', 'guard_name' => 'web']);

        Role::where('guard_name', 'web')
            ->whereNotIn('name', ['Admin', 'Volunteer'])
            ->delete();

        $password = '12345678';
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => $password,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        )->syncRoles(['Admin']);
    }
}