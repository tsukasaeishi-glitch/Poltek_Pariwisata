<?php

namespace App\Policies;

use App\Models\TourPackage;
use App\Models\User;

class TourPackagePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, TourPackage $tourPackage): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, TourPackage $tourPackage): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, TourPackage $tourPackage): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
