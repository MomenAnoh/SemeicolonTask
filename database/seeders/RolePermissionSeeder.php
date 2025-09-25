<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'view users',
            'create users',
            'update users',
            'delete users',
            'view groups',
            'create groups',
            'update groups',
            'delete groups',
            'view permissions',
            'create permissions',
            'update permissions',
            'delete permissions',
            'assign users to groups',
            'remove users from groups',
            'assign permissions to groups',
            'remove permissions from groups',

        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }
    }
}
