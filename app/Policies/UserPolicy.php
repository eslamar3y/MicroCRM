<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User as UserModel;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser, UserModel $user): bool
    {
        return $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:User');
    }

    public function update(AuthUser $authUser, UserModel $user): bool
    {
        return $authUser->can('Update:User');
    }

    public function delete(AuthUser $authUser, UserModel $user): bool
    {
        return $authUser->can('Delete:User');
    }
}
