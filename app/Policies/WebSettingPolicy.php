<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\WebSetting;
use Illuminate\Auth\Access\HandlesAuthorization;

class WebSettingPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WebSetting');
    }

    public function view(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('View:WebSetting');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WebSetting');
    }

    public function update(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('Update:WebSetting');
    }

    public function delete(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('Delete:WebSetting');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:WebSetting');
    }

    public function restore(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('Restore:WebSetting');
    }

    public function forceDelete(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('ForceDelete:WebSetting');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WebSetting');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WebSetting');
    }

    public function replicate(AuthUser $authUser, WebSetting $webSetting): bool
    {
        return $authUser->can('Replicate:WebSetting');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WebSetting');
    }

}