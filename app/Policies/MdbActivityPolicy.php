<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MdbActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class MdbActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MdbActivity');
    }

    public function view(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('View:MdbActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MdbActivity');
    }

    public function update(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('Update:MdbActivity');
    }

    public function delete(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('Delete:MdbActivity');
    }

    public function restore(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('Restore:MdbActivity');
    }

    public function forceDelete(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('ForceDelete:MdbActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MdbActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MdbActivity');
    }

    public function replicate(AuthUser $authUser, MdbActivity $mdbActivity): bool
    {
        return $authUser->can('Replicate:MdbActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MdbActivity');
    }

}