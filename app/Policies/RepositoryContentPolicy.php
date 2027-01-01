<?php

namespace App\Policies;

use App\Models\RepositoryContent;
use App\Models\User;

class RepositoryContentPolicy
{
    public function viewAny(User $user): bool { return $user->isEditor(); }
    public function view(User $user, RepositoryContent $content): bool { return $user->isEditor(); }
    public function create(User $user): bool { return $user->isEditor(); }
    public function update(User $user, RepositoryContent $content): bool { return $user->isEditor(); }
    public function delete(User $user, RepositoryContent $content): bool { return $user->isAdmin(); }
    public function deleteAny(User $user): bool { return $user->isAdmin(); }
    public function forceDelete(User $user, RepositoryContent $content): bool { return false; }
    public function forceDeleteAny(User $user): bool { return false; }
    public function restore(User $user, RepositoryContent $content): bool { return false; }
    public function restoreAny(User $user): bool { return false; }
    public function reorder(User $user): bool { return false; }
}
