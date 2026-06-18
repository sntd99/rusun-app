<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'superadmin@rusun.local'],
            [
                'name' => 'Super Admin',
                'password' => 'Password123!', // untuk local. Nanti ganti di production!
                'is_active' => true,
            ]
        );

        $superRole = Role::where('slug', 'super_admin')->first();
        if ($superRole) {
            $user->roles()->syncWithoutDetaching([$superRole->id]);
        }
    }
}
