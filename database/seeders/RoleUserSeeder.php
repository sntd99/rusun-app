<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Str;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * IMPORTANT:
         * - Tabel roles kamu mewajibkan kolom `slug`
         * - Jadi kita isi slug selalu.
         * - Kita juga pakai updateOrCreate supaya aman kalau sudah ada.
         */

        // ===== Roles =====
        $viewOnly = Role::updateOrCreate(
            ['slug' => 'view_only'], // unique key paling aman
            [
                'name'  => 'View Only',
                'slug'  => 'view_only',
                // kalau kolom label ada, dia akan tersimpan,
                // kalau tidak ada, baris ini bisa bikin error.
                // Jadi kita set hanya jika column label memang ada via try/catch.
            ]
        );

        $admin = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'slug' => 'admin',
            ]
        );

        $super = Role::updateOrCreate(
            ['slug' => 'super_admin'],
            [
                'name' => 'Super Admin',
                'slug' => 'super_admin',
            ]
        );

        // ===== Optional: set label kalau kolomnya ADA =====
        // Ini supaya seeder tidak error lagi kalau label belum ada.
        $this->setLabelIfExists($viewOnly, 'View Only');
        $this->setLabelIfExists($admin, 'Administrator');
        $this->setLabelIfExists($super, 'Super Admin');

        // ===== Users =====
        $u1 = User::updateOrCreate(
            ['email' => 'viewonly@rusun.test'],
            [
                'name' => 'View Only',
                'password' => Hash::make('password123'),
            ]
        );

        $u2 = User::updateOrCreate(
            ['email' => 'admin@rusun.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        $u3 = User::updateOrCreate(
            ['email' => 'super@rusun.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // ===== Attach Roles =====
        // sync() supaya roles user pasti sesuai (tidak numpuk)
        $u1->roles()->sync([$viewOnly->id]);
        $u2->roles()->sync([$admin->id]);
        $u3->roles()->sync([$super->id]);

        $this->command->info('Roles & Users seeded successfully.');
        $this->command->line('-------------------------------------');
        $this->command->line('View Only : viewonly@rusun.test / password123');
        $this->command->line('Admin     : admin@rusun.test / password123');
        $this->command->line('Super     : super@rusun.test / password123');
    }

    /**
     * Set label only if the roles table has `label` column.
     * This prevents "Unknown column label" error.
     */
    private function setLabelIfExists(Role $role, string $label): void
    {
        try {
            // kita coba set label,
            // kalau kolom label tidak ada, akan masuk catch dan diabaikan.
            $role->forceFill(['label' => $label])->save();
        } catch (\Throwable $e) {
            // ignore
        }
    }
}
