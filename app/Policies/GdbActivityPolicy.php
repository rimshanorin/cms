<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\GdbActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class GdbActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GdbActivity');
    }

    public function view(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('View:GdbActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GdbActivity');
    }

    public function update(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('Update:GdbActivity');
    }

    public function delete(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('Delete:GdbActivity');
    }

    public function restore(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('Restore:GdbActivity');
    }

    public function forceDelete(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('ForceDelete:GdbActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:GdbActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:GdbActivity');
    }

    public function replicate(AuthUser $authUser, GdbActivity $gdbActivity): bool
    {
        return $authUser->can('Replicate:GdbActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:GdbActivity');
    }

}