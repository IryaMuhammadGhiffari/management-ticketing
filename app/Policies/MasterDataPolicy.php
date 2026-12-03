<?php

namespace App\Policies;

use App\Models\User;

/**
 * Dasar hak akses master data mengikuti dok 04 Bagian 5:
 * Admin boleh buat/ubah, Helpdesk dan Direktur hanya membaca.
 */
abstract class MasterDataPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'helpdesk', 'director']);
    }

    public function view(User $user, mixed $model): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, mixed $model): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, mixed $model): bool
    {
        return $user->hasRole('admin');
    }

    public function restore(User $user, mixed $model): bool
    {
        return false;
    }

    public function forceDelete(User $user, mixed $model): bool
    {
        return false;
    }
}
