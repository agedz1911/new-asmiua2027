<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CategorySession;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategorySessionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CategorySession');
    }

    public function view(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('View:CategorySession');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CategorySession');
    }

    public function update(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('Update:CategorySession');
    }

    public function delete(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('Delete:CategorySession');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CategorySession');
    }

    public function restore(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('Restore:CategorySession');
    }

    public function forceDelete(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('ForceDelete:CategorySession');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CategorySession');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CategorySession');
    }

    public function replicate(AuthUser $authUser, CategorySession $categorySession): bool
    {
        return $authUser->can('Replicate:CategorySession');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CategorySession');
    }

}