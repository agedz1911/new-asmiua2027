<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RegInfo;
use Illuminate\Auth\Access\HandlesAuthorization;

class RegInfoPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RegInfo');
    }

    public function view(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('View:RegInfo');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RegInfo');
    }

    public function update(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('Update:RegInfo');
    }

    public function delete(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('Delete:RegInfo');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RegInfo');
    }

    public function restore(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('Restore:RegInfo');
    }

    public function forceDelete(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('ForceDelete:RegInfo');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RegInfo');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RegInfo');
    }

    public function replicate(AuthUser $authUser, RegInfo $regInfo): bool
    {
        return $authUser->can('Replicate:RegInfo');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RegInfo');
    }

}