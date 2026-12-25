<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'lab',
            'doctor',
            'user',
            'role',
            'booking',
            'prescription',
            'test',
            'package',
            'setting',
            'page',
            'blog',
            'announcement',
            'specialty',
            // ➕ Add all your modules here
        ];

        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissionName = "{$module}.{$action}";
                Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'web']);
            }
        }

        $this->command->info('Permissions seeded successfully.');
    }
}

