<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryFaculty;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryFacultyPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryFaculty');
    }

    public function view(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('View:CategoryFaculty');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryFaculty');
    }

    public function update(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('Update:CategoryFaculty');
    }

    public function delete(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('Delete:CategoryFaculty');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryFaculty');
    }

    public function restore(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('Restore:CategoryFaculty');
    }

    public function forceDelete(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('ForceDelete:CategoryFaculty');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryFaculty');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryFaculty');
    }

    public function replicate(AuthUser $authUser, CategoryFaculty $categoryFaculty): bool
    {
        return $authUser->can('Replicate:CategoryFaculty');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryFaculty');
    }

}