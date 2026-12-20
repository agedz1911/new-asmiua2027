<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryPapper;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPapperPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryPapper');
    }

    public function view(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('View:CategoryPapper');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryPapper');
    }

    public function update(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('Update:CategoryPapper');
    }

    public function delete(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('Delete:CategoryPapper');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryPapper');
    }

    public function restore(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('Restore:CategoryPapper');
    }

    public function forceDelete(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('ForceDelete:CategoryPapper');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryPapper');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryPapper');
    }

    public function replicate(AuthUser $authUser, CategoryPapper $categoryPapper): bool
    {
        return $authUser->can('Replicate:CategoryPapper');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryPapper');
    }

}