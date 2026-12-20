<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategorySponsor;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategorySponsorPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategorySponsor');
    }

    public function view(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('View:CategorySponsor');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategorySponsor');
    }

    public function update(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('Update:CategorySponsor');
    }

    public function delete(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('Delete:CategorySponsor');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategorySponsor');
    }

    public function restore(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('Restore:CategorySponsor');
    }

    public function forceDelete(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('ForceDelete:CategorySponsor');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategorySponsor');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategorySponsor');
    }

    public function replicate(AuthUser $authUser, CategorySponsor $categorySponsor): bool
    {
        return $authUser->can('Replicate:CategorySponsor');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategorySponsor');
    }

}