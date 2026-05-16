<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $resources = ['Customer', 'Deal', 'Activity', 'Stage', 'User'];
        $actions = ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'DeleteAny', 'Restore', 'ForceDelete', 'ForceDeleteAny', 'RestoreAny', 'Replicate', 'Reorder'];

        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::findOrCreate("{$action}:{$resource}");
            }
        }

        $admin = Role::findByName('admin');
        $manager = Role::findByName('sales_manager');
        $sales = Role::findByName('sales_person');

        $admin->syncPermissions(Permission::all());

        $limited = Permission::whereIn('name', [
            'ViewAny:Customer', 'View:Customer', 'Create:Customer', 'Update:Customer',
            'ViewAny:Deal', 'View:Deal', 'Create:Deal', 'Update:Deal',
        ])->get();

        $manager->syncPermissions($limited);
        $sales->syncPermissions($limited);
    }
}
