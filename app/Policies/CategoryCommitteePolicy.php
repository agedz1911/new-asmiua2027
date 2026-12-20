<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryCommittee;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryCommitteePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryCommittee');
    }

    public function view(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('View:CategoryCommittee');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryCommittee');
    }

    public function update(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('Update:CategoryCommittee');
    }

    public function delete(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('Delete:CategoryCommittee');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryCommittee');
    }

    public function restore(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('Restore:CategoryCommittee');
    }

    public function forceDelete(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('ForceDelete:CategoryCommittee');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryCommittee');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryCommittee');
    }

    public function replicate(AuthUser $authUser, CategoryCommittee $categoryCommittee): bool
    {
        return $authUser->can('Replicate:CategoryCommittee');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryCommittee');
    }

}