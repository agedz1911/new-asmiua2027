<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SchedulePapper;
use Illuminate\Auth\Access\HandlesAuthorization;

class SchedulePapperPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SchedulePapper');
    }

    public function view(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('View:SchedulePapper');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SchedulePapper');
    }

    public function update(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('Update:SchedulePapper');
    }

    public function delete(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('Delete:SchedulePapper');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SchedulePapper');
    }

    public function restore(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('Restore:SchedulePapper');
    }

    public function forceDelete(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('ForceDelete:SchedulePapper');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SchedulePapper');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SchedulePapper');
    }

    public function replicate(AuthUser $authUser, SchedulePapper $schedulePapper): bool
    {
        return $authUser->can('Replicate:SchedulePapper');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SchedulePapper');
    }

}