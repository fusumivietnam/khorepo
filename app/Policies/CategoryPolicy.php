<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool { return $user->isEditor(); }
    public function view(User $user, Category $category): bool { return $user->isEditor(); }
    public function create(User $user): bool { return $user->isAdmin(); }
    public function update(User $user, Category $category): bool { return $user->isAdmin(); }
    public function delete(User $user, Category $category): bool { return $user->isAdmin(); }
    public function deleteAny(User $user): bool { return $user->isAdmin(); }
    public function forceDelete(User $user, Category $category): bool { return false; }
    public function forceDeleteAny(User $user): bool { return false; }
    public function restore(User $user, Category $category): bool { return false; }
    public function restoreAny(User $user): bool { return false; }
    public function reorder(User $user): bool { return false; }
}
