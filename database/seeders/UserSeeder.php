<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $operatorRole = Role::where('slug', 'operator')->first();
        $viewerRole = Role::where('slug', 'viewer')->first();

        // Create Admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'is_active' => true,
        ]);

        // Create Operator users
        User::create([
            'name' => 'John Operator',
            'email' => 'operator1@example.com',
            'password' => Hash::make('password'),
            'role_id' => $operatorRole->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Jane Operator',
            'email' => 'operator2@example.com',
            'password' => Hash::make('password'),
            'role_id' => $operatorRole->id,
            'is_active' => true,
        ]);

        // Create Viewer users
        User::create([
            'name' => 'Bob Viewer',
            'email' => 'viewer1@example.com',
            'password' => Hash::make('password'),
            'role_id' => $viewerRole->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Alice Viewer',
            'email' => 'viewer2@example.com',
            'password' => Hash::make('password'),
            'role_id' => $viewerRole->id,
            'is_active' => true,
        ]);
    }
}
