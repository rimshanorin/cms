<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SessionActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class SessionActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SessionActivity');
    }

    public function view(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('View:SessionActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SessionActivity');
    }

    public function update(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('Update:SessionActivity');
    }

    public function delete(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('Delete:SessionActivity');
    }

    public function restore(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('Restore:SessionActivity');
    }

    public function forceDelete(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('ForceDelete:SessionActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SessionActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SessionActivity');
    }

    public function replicate(AuthUser $authUser, SessionActivity $sessionActivity): bool
    {
        return $authUser->can('Replicate:SessionActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SessionActivity');
    }

}