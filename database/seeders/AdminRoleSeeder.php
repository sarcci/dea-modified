<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminRoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'editor',
            'displayed_name' => 'Editor'

        ]);

        Role::create ([
            'name' => 'admin',
            'displayed_name' => 'Administrator'
        ]);

        $admin = User::get()->where('email', 'admin@dea.com')->first();
        $role = Role::get()->where('name', 'admin')->first();

        $admin->roles()->attach($role);
    }
}
