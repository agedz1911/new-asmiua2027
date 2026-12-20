<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ScheduleSession;
use Illuminate\Auth\Access\HandlesAuthorization;

class ScheduleSessionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ScheduleSession');
    }

    public function view(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('View:ScheduleSession');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ScheduleSession');
    }

    public function update(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('Update:ScheduleSession');
    }

    public function delete(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('Delete:ScheduleSession');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ScheduleSession');
    }

    public function restore(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('Restore:ScheduleSession');
    }

    public function forceDelete(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('ForceDelete:ScheduleSession');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ScheduleSession');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ScheduleSession');
    }

    public function replicate(AuthUser $authUser, ScheduleSession $scheduleSession): bool
    {
        return $authUser->can('Replicate:ScheduleSession');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ScheduleSession');
    }

}