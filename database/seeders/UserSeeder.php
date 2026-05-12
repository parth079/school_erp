<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        User::updateOrCreate(
            ['email' => 'superadmin@school.test'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'role_id' => $superAdminRole->id,
                'phone' => '9876543210',
                'is_active' => true,
            ]
        );

        // Admin
        $adminRole = Role::where('slug', 'admin')->first();
        User::updateOrCreate(
            ['email' => 'admin@school.test'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
                'phone' => '9876543211',
                'is_active' => true,
            ]
        );

        // Teacher
        $teacherRole = Role::where('slug', 'teacher')->first();
        User::updateOrCreate(
            ['email' => 'teacher@school.test'],
            [
                'name' => 'Teacher User',
                'password' => bcrypt('password'),
                'role_id' => $teacherRole->id,
                'phone' => '9876543212',
                'is_active' => true,
            ]
        );

        // Student
        $studentRole = Role::where('slug', 'student')->first();
        User::updateOrCreate(
            ['email' => 'student@school.test'],
            [
                'name' => 'Student User',
                'password' => bcrypt('password'),
                'role_id' => $studentRole->id,
                'phone' => '9876543213',
                'is_active' => true,
            ]
        );

        // Accountant
        $accountantRole = Role::where('slug', 'accountant')->first();
        User::updateOrCreate(
            ['email' => 'accountant@school.test'],
            [
                'name' => 'Accountant User',
                'password' => bcrypt('password'),
                'role_id' => $accountantRole->id,
                'phone' => '9876543214',
                'is_active' => true,
            ]
        );
    }
}
