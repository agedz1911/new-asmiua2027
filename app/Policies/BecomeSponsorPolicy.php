<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\BecomeSponsor;
use Illuminate\Auth\Access\HandlesAuthorization;

class BecomeSponsorPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:BecomeSponsor');
    }

    public function view(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('View:BecomeSponsor');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:BecomeSponsor');
    }

    public function update(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('Update:BecomeSponsor');
    }

    public function delete(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('Delete:BecomeSponsor');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:BecomeSponsor');
    }

    public function restore(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('Restore:BecomeSponsor');
    }

    public function forceDelete(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('ForceDelete:BecomeSponsor');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:BecomeSponsor');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:BecomeSponsor');
    }

    public function replicate(AuthUser $authUser, BecomeSponsor $becomeSponsor): bool
    {
        return $authUser->can('Replicate:BecomeSponsor');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:BecomeSponsor');
    }

}