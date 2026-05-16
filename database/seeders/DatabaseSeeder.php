<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $roles = ['admin', 'sales_manager', 'sales_person'];

        foreach ($roles as $roleName) {
            Role::findOrCreate($roleName);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            ['name' => 'Admin', 'password' => Hash::make('12345678')]
        );
        $admin->assignRole('admin');

        $manager = User::firstOrCreate(
            ['email' => 'manager@admin.com'],
            ['name' => 'Sales Manager', 'password' => Hash::make('12345678')]
        );
        $manager->assignRole('sales_manager');

        if (!$manager->wasRecentlyCreated) {
            $manager->update(['name' => 'Sales Manager']);
        }

        $sales = User::firstOrCreate(
            ['email' => 'sales@admin.com'],
            ['name' => 'Sales Person', 'password' => Hash::make('12345678'), 'manager_id' => $manager->id]
        );
        $sales->assignRole('sales_person');

        if ($sales->wasRecentlyCreated) {
            $sales->update(['manager_id' => $manager->id]);
        } else {
            $sales->update(['manager_id' => $manager->id, 'name' => 'Sales Person']);
        }

        $this->call(PermissionSeeder::class);
        $this->call(StageSeeder::class);

        if (\App\Models\Customer::count() === 0) {
            \App\Models\Customer::factory(50)->create();
        }

        if (\App\Models\Deal::count() === 0) {
            \App\Models\Deal::factory(30)->create();
        }
    }
}
