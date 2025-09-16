<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotePolicy
{
    use HandlesAuthorization;

    public function view(User $user, Note $note): bool
    {
        if ($user->id === $note->user_id) {
            return true;
        }

        if ($note->is_public) {
            return true;
        }

        return $note->sharedWith()->where('shared_to_user_id', $user->id)->exists();
    }

    public function update(User $user, Note $note): bool
    {
        return $user->id === $note->user_id;
    }

    public function delete(User $user, Note $note): bool
    {
        return $user->id === $note->user_id;
    }
}
