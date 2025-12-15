<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DefaultUserRole extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'add book',
            'edit book',
            'delete book',
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $roleAdmin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $roleGuest = Role::firstOrCreate([
            'name' => 'guest',
            'guard_name' => 'web',
        ]);

        // ADMIN DEFAULT (TANPA DELETE)
        $roleAdmin->syncPermissions([
            'add book',
            'edit book',
            'view dashboard',
        ]);

        // GUEST (VIEW ONLY)
        $roleGuest->syncPermissions([
            'view dashboard',
        ]);

        $joko = User::firstOrCreate(
            ['email' => 'joko@example.com'],
            [
                'name' => 'Joko',
                'password' => bcrypt('password'),
            ]
        );
        $joko->assignRole($roleAdmin);
        $joko->givePermissionTo('delete book');

        // ADMIN BIASA (TIDAK BISA DELETE)
        $dodo = User::firstOrCreate(
            ['email' => 'dodo@example.com'],
            [
                'name' => 'Dodo',
                'password' => bcrypt('password'),
            ]
        );
        $dodo->assignRole($roleAdmin);

        // USER GUEST
        $guestUser = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Guest User',
                'password' => bcrypt('password'),
            ]
        );
        $guestUser->assignRole($roleGuest);
    }
}
