<?php

namespace App\Policies;

use App\Models\Transcript;
use App\Models\User;

class TranscriptPolicy
{
    /**
     * Mahasiswa hanya boleh mengunduh transkrip miliknya sendiri; admin boleh melihat seluruhnya.
     */
    public function view(User $user, Transcript $transcript): bool
    {
        return match ($user->role) {
            'admin' => true,
            'mahasiswa' => $transcript->user_id === $user->id,
            default => false,
        };
    }

    /**
     * Mahasiswa hanya boleh mencetak transkrip untuk dirinya sendiri; admin boleh untuk mahasiswa mana pun.
     */
    public function create(User $user, User $student): bool
    {
        return match ($user->role) {
            'admin' => true,
            'mahasiswa' => $user->id === $student->id,
            default => false,
        };
    }
}
