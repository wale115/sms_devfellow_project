<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// Import the Role model from Spatie package
use Spatie\Permission\Models\Role;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): Void
    {
        //define all the roles in the system
        $roles = ['SuperAdmin', 'SchoolAdmin', 'Teacher', 'Student', 'Parent', 'Accountant', 'Librarian', 'Receptionist'];

        //loop through each role and create it in the database
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
    }
    // optional: you can log a message confirming seeding
    // echo "Roles seeded successfully.\n";
    }
}
