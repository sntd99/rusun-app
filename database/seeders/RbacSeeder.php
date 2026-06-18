<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $viewOnly = Role::firstOrCreate(['slug' => 'view_only'], ['name' => 'View Only']);
        $admin    = Role::firstOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $super    = Role::firstOrCreate(['slug' => 'super_admin'], ['name' => 'Super Admin']);

        // Permissions (bisa kamu tambah kapan saja)
        $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'dashboard.view', 'group' => 'dashboard'],

            ['name' => 'Manage Units', 'slug' => 'unit.manage', 'group' => 'inventory'],
            ['name' => 'Manage Penyewa', 'slug' => 'penyewa.manage', 'group' => 'inventory'],
            ['name' => 'Manage Penduduk', 'slug' => 'penduduk.manage', 'group' => 'inventory'],

            ['name' => 'Manage Billing', 'slug' => 'billing.manage', 'group' => 'billing'],
            ['name' => 'Print Invoice', 'slug' => 'invoice.print', 'group' => 'billing'],
            ['name' => 'View Reports', 'slug' => 'report.view', 'group' => 'billing'],

            ['name' => 'Manage Users', 'slug' => 'user.manage', 'group' => 'admin'],
            ['name' => 'Manage Roles', 'slug' => 'role.manage', 'group' => 'admin'],
            ['name' => 'View Activity Logs', 'slug' => 'activity.view', 'group' => 'admin'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // Attach permissions to roles
        $viewOnly->permissions()->sync(
            Permission::whereIn('slug', ['dashboard.view'])->pluck('id')->all()
        );

        $admin->permissions()->sync(
            Permission::whereIn('slug', [
                'dashboard.view','unit.manage','penyewa.manage','penduduk.manage',
                'billing.manage','invoice.print','report.view'
            ])->pluck('id')->all()
        );

        $super->permissions()->sync(Permission::pluck('id')->all());
    }
}
