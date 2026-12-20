<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryVisiting;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryVisitingPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryVisiting');
    }

    public function view(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('View:CategoryVisiting');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryVisiting');
    }

    public function update(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('Update:CategoryVisiting');
    }

    public function delete(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('Delete:CategoryVisiting');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryVisiting');
    }

    public function restore(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('Restore:CategoryVisiting');
    }

    public function forceDelete(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('ForceDelete:CategoryVisiting');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryVisiting');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryVisiting');
    }

    public function replicate(AuthUser $authUser, CategoryVisiting $categoryVisiting): bool
    {
        return $authUser->can('Replicate:CategoryVisiting');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryVisiting');
    }

}