<?php
namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'description' => 'Full system access with user management capabilities',
            ],
            [
                'name' => 'Operator',
                'slug' => 'operator',
                'description' => 'Can upload and manage their own documents',
            ],
            [
                'name' => 'Viewer',
                'slug' => 'viewer',
                'description' => 'Can view and download all documents',
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
