<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryGuidelineAbstract;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryGuidelineAbstractPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryGuidelineAbstract');
    }

    public function view(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('View:CategoryGuidelineAbstract');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryGuidelineAbstract');
    }

    public function update(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('Update:CategoryGuidelineAbstract');
    }

    public function delete(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('Delete:CategoryGuidelineAbstract');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryGuidelineAbstract');
    }

    public function restore(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('Restore:CategoryGuidelineAbstract');
    }

    public function forceDelete(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('ForceDelete:CategoryGuidelineAbstract');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryGuidelineAbstract');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryGuidelineAbstract');
    }

    public function replicate(AuthUser $authUser, CategoryGuidelineAbstract $categoryGuidelineAbstract): bool
    {
        return $authUser->can('Replicate:CategoryGuidelineAbstract');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryGuidelineAbstract');
    }

}