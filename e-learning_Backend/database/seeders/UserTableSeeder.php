<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Lesson;
use App\Models\Permission;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // roles (idempotent)
        $admin_role = Role::updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'admin']
        );

        $teacher_role = Role::updateOrCreate(
            ['slug' => 'teacher'],
            ['name' => 'teacher']
        );

        $student_role = Role::updateOrCreate(
            ['slug' => 'student'],
            ['name' => 'student']
        );

        // users (idempotent) + email_verified + basic profile
        $now = Carbon::now();

        $admin = User::updateOrCreate(
            ['username' => 'admin', 'email' => 'admin@test.com'],
            [
                'password' => Hash::make(123456),
                'type' => 0,
                'email_verified_at' => $now,
            ]
        );

        $teacher = User::updateOrCreate(
            ['username' => 'teacher', 'email' => 'teacher@test.com'],
            [
                'password' => Hash::make(123456),
                'type' => 1,
                'email_verified_at' => $now,
            ]
        );

        $student = User::updateOrCreate(
            ['username' => 'student', 'email' => 'student@test.com'],
            [
                'password' => Hash::make(123456),
                'type' => 2,
                'email_verified_at' => $now,
            ]
        );

        // user info (avoid ACC017)
        UserInfo::updateOrCreate(
            ['user_id' => $admin->id],
            ['name' => 'Admin']
        );
        UserInfo::updateOrCreate(
            ['user_id' => $teacher->id],
            ['name' => 'Teacher']
        );
        UserInfo::updateOrCreate(
            ['user_id' => $student->id],
            ['name' => 'Student']
        );

        // attach roles (sync to avoid duplicates)
        $admin->roles()->syncWithoutDetaching([$admin_role->id]);
        $teacher->roles()->syncWithoutDetaching([$teacher_role->id]);
        $student->roles()->syncWithoutDetaching([$student_role->id]);
    }
}
