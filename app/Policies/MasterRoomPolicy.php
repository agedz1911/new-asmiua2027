<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\MasterRoom;
use Illuminate\Auth\Access\HandlesAuthorization;

class MasterRoomPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:MasterRoom');
    }

    public function view(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('View:MasterRoom');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:MasterRoom');
    }

    public function update(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('Update:MasterRoom');
    }

    public function delete(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('Delete:MasterRoom');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:MasterRoom');
    }

    public function restore(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('Restore:MasterRoom');
    }

    public function forceDelete(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('ForceDelete:MasterRoom');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:MasterRoom');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:MasterRoom');
    }

    public function replicate(AuthUser $authUser, MasterRoom $masterRoom): bool
    {
        return $authUser->can('Replicate:MasterRoom');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:MasterRoom');
    }

}