<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategoryReg;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryRegPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategoryReg');
    }

    public function view(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('View:CategoryReg');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategoryReg');
    }

    public function update(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('Update:CategoryReg');
    }

    public function delete(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('Delete:CategoryReg');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategoryReg');
    }

    public function restore(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('Restore:CategoryReg');
    }

    public function forceDelete(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('ForceDelete:CategoryReg');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategoryReg');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategoryReg');
    }

    public function replicate(AuthUser $authUser, CategoryReg $categoryReg): bool
    {
        return $authUser->can('Replicate:CategoryReg');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategoryReg');
    }

}