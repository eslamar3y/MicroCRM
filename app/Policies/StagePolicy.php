<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Stage;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Auth\Access\HandlesAuthorization;

class StagePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Stage');
    }

    public function view(AuthUser $authUser, Stage $stage): bool
    {
        return $authUser->can('View:Stage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Stage');
    }

    public function update(AuthUser $authUser, Stage $stage): bool
    {
        return $authUser->can('Update:Stage');
    }

    public function delete(AuthUser $authUser, Stage $stage): bool
    {
        return $authUser->can('Delete:Stage');
    }
}
