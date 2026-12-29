<?php

namespace App\Policies;

use App\Models\TourGallery;
use App\Models\User;

class TourGalleryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, TourGallery $tourGallery): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, TourGallery $tourGallery): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, TourGallery $tourGallery): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
