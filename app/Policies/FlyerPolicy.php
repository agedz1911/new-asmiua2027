<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Flyer;
use Illuminate\Auth\Access\HandlesAuthorization;

class FlyerPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Flyer');
    }

    public function view(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('View:Flyer');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Flyer');
    }

    public function update(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('Update:Flyer');
    }

    public function delete(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('Delete:Flyer');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Flyer');
    }

    public function restore(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('Restore:Flyer');
    }

    public function forceDelete(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('ForceDelete:Flyer');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Flyer');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Flyer');
    }

    public function replicate(AuthUser $authUser, Flyer $flyer): bool
    {
        return $authUser->can('Replicate:Flyer');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Flyer');
    }

}