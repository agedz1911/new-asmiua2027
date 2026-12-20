<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ImportantDate;
use Illuminate\Auth\Access\HandlesAuthorization;

class ImportantDatePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ImportantDate');
    }

    public function view(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('View:ImportantDate');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ImportantDate');
    }

    public function update(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('Update:ImportantDate');
    }

    public function delete(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('Delete:ImportantDate');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ImportantDate');
    }

    public function restore(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('Restore:ImportantDate');
    }

    public function forceDelete(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('ForceDelete:ImportantDate');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ImportantDate');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ImportantDate');
    }

    public function replicate(AuthUser $authUser, ImportantDate $importantDate): bool
    {
        return $authUser->can('Replicate:ImportantDate');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ImportantDate');
    }

}