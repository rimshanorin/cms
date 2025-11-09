<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\EmailActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class EmailActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:EmailActivity');
    }

    public function view(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('View:EmailActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:EmailActivity');
    }

    public function update(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('Update:EmailActivity');
    }

    public function delete(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('Delete:EmailActivity');
    }

    public function restore(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('Restore:EmailActivity');
    }

    public function forceDelete(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('ForceDelete:EmailActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:EmailActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:EmailActivity');
    }

    public function replicate(AuthUser $authUser, EmailActivity $emailActivity): bool
    {
        return $authUser->can('Replicate:EmailActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:EmailActivity');
    }

}