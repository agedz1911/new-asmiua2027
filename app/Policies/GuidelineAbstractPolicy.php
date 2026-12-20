<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\GuidelineAbstract;
use Illuminate\Auth\Access\HandlesAuthorization;

class GuidelineAbstractPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GuidelineAbstract');
    }

    public function view(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('View:GuidelineAbstract');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GuidelineAbstract');
    }

    public function update(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('Update:GuidelineAbstract');
    }

    public function delete(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('Delete:GuidelineAbstract');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GuidelineAbstract');
    }

    public function restore(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('Restore:GuidelineAbstract');
    }

    public function forceDelete(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('ForceDelete:GuidelineAbstract');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:GuidelineAbstract');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:GuidelineAbstract');
    }

    public function replicate(AuthUser $authUser, GuidelineAbstract $guidelineAbstract): bool
    {
        return $authUser->can('Replicate:GuidelineAbstract');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:GuidelineAbstract');
    }

}