<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

/**
 * Matriks dok 04 Bagian 5:
 * Admin baca, Helpdesk buat/ubah lewat mesin status, Direktur baca.
 */
class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'helpdesk', 'director']);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('helpdesk');
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('helpdesk');
    }

    /**
     * Tiket tidak pernah boleh dihapus (US-AU-02).
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
