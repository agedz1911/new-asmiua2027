<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\DownloadSchedule;
use Illuminate\Auth\Access\HandlesAuthorization;

class DownloadSchedulePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DownloadSchedule');
    }

    public function view(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('View:DownloadSchedule');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DownloadSchedule');
    }

    public function update(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('Update:DownloadSchedule');
    }

    public function delete(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('Delete:DownloadSchedule');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:DownloadSchedule');
    }

    public function restore(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('Restore:DownloadSchedule');
    }

    public function forceDelete(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('ForceDelete:DownloadSchedule');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DownloadSchedule');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DownloadSchedule');
    }

    public function replicate(AuthUser $authUser, DownloadSchedule $downloadSchedule): bool
    {
        return $authUser->can('Replicate:DownloadSchedule');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DownloadSchedule');
    }

}