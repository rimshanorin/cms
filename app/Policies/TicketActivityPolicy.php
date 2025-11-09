<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\TicketActivity;
use Illuminate\Auth\Access\HandlesAuthorization;

class TicketActivityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TicketActivity');
    }

    public function view(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('View:TicketActivity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TicketActivity');
    }

    public function update(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('Update:TicketActivity');
    }

    public function delete(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('Delete:TicketActivity');
    }

    public function restore(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('Restore:TicketActivity');
    }

    public function forceDelete(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('ForceDelete:TicketActivity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TicketActivity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TicketActivity');
    }

    public function replicate(AuthUser $authUser, TicketActivity $ticketActivity): bool
    {
        return $authUser->can('Replicate:TicketActivity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TicketActivity');
    }

}