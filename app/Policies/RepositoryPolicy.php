<?php

namespace App\Policies;

use App\Models\Repository;
use App\Models\User;

class RepositoryPolicy
{
    public function viewAny(User $user): bool { return $user->isEditor(); }
    public function view(User $user, Repository $repository): bool { return $user->isEditor(); }
    public function create(User $user): bool { return $user->isEditor(); }
    public function update(User $user, Repository $repository): bool { return $user->isEditor(); }
    public function delete(User $user, Repository $repository): bool { return $user->isAdmin(); }
    public function deleteAny(User $user): bool { return $user->isAdmin(); }
    public function forceDelete(User $user, Repository $repository): bool { return false; }
    public function forceDeleteAny(User $user): bool { return false; }
    public function restore(User $user, Repository $repository): bool { return false; }
    public function restoreAny(User $user): bool { return false; }
    public function reorder(User $user): bool { return false; }
}
