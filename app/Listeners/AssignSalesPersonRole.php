<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Spatie\Permission\Contracts\Role;

class AssignSalesPersonRole
{
    public function handle(Registered $event): void
    {
        $role = app(Role::class)->findByName('sales_person');
        $event->user->assignRole($role);
    }
}
