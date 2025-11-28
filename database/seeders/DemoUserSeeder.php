<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole   = Role::where('name', 'admin')->first();
        $teacherRole = Role::where('name', 'teacher')->first();
        $studentRole = Role::where('name', 'student')->first();

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );
        if ($adminRole) {
            $admin->roles()->syncWithoutDetaching([$adminRole->id]);
        }

        // Teacher user
        $teacher = User::firstOrCreate(
            ['email' => 'teacher1@example.com'],
            [
                'name'     => 'Teacher One',
                'password' => Hash::make('password123'),
            ]
        );
        if ($teacherRole) {
            $teacher->roles()->syncWithoutDetaching([$teacherRole->id]);
        }

        // Student user
        $student = User::firstOrCreate(
            ['email' => 'student1@example.com'],
            [
                'name'     => 'Student One',
                'password' => Hash::make('password123'),
            ]
        );
        if ($studentRole) {
            $student->roles()->syncWithoutDetaching([$studentRole->id]);
        }
    }
}
