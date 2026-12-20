<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\WelcomeMessage;
use Illuminate\Auth\Access\HandlesAuthorization;

class WelcomeMessagePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:WelcomeMessage');
    }

    public function view(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('View:WelcomeMessage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:WelcomeMessage');
    }

    public function update(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('Update:WelcomeMessage');
    }

    public function delete(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('Delete:WelcomeMessage');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:WelcomeMessage');
    }

    public function restore(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('Restore:WelcomeMessage');
    }

    public function forceDelete(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('ForceDelete:WelcomeMessage');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:WelcomeMessage');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:WelcomeMessage');
    }

    public function replicate(AuthUser $authUser, WelcomeMessage $welcomeMessage): bool
    {
        return $authUser->can('Replicate:WelcomeMessage');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:WelcomeMessage');
    }

}