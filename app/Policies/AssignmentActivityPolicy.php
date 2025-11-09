<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AssignmentActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class AssignmentActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AssignmentActivity');
    }

    public function view(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('View:AssignmentActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AssignmentActivity');
    }

    public function update(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('Update:AssignmentActivity');
    }

    public function delete(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('Delete:AssignmentActivity');
    }

    public function restore(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('Restore:AssignmentActivity');
    }

    public function forceDelete(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('ForceDelete:AssignmentActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AssignmentActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AssignmentActivity');
    }

    public function replicate(AuthUser $authUser, AssignmentActivity $assignmentActivity): bool
    {
        return $authUser->can('Replicate:AssignmentActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AssignmentActivity');
    }

}