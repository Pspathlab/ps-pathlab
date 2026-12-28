<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('super_admin.name'));
        $email = strtolower(trim((string) config('super_admin.email')));
        $password = (string) config('super_admin.password');

        if ($name === '' || $email === '' || $password === '') {
            throw new \RuntimeException(
                'SUPER_ADMIN_NAME, SUPER_ADMIN_EMAIL, and SUPER_ADMIN_PASSWORD must be configured before seeding.'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('SUPER_ADMIN_EMAIL is not a valid email address.');
        }

        if (app()->isProduction() && strlen($password) < 12) {
            throw new \RuntimeException('SUPER_ADMIN_PASSWORD must contain at least 12 characters in production.');
        }

        $role = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $superAdmin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
            ]
        );

        $superAdmin->assignRole($role);

        $this->command->info("Super admin ready: {$superAdmin->email}");
    }
}
