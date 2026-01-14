<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ArtistProfile;
use Illuminate\Auth\Access\HandlesAuthorization;

class ArtistProfilePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ArtistProfile');
    }

    public function view(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('View:ArtistProfile');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ArtistProfile');
    }

    public function update(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('Update:ArtistProfile');
    }

    public function delete(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('Delete:ArtistProfile');
    }

    public function restore(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('Restore:ArtistProfile');
    }

    public function forceDelete(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('ForceDelete:ArtistProfile');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ArtistProfile');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ArtistProfile');
    }

    public function replicate(AuthUser $authUser, ArtistProfile $artistProfile): bool
    {
        return $authUser->can('Replicate:ArtistProfile');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ArtistProfile');
    }

}