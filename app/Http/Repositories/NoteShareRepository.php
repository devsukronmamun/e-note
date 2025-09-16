<?php
namespace App\Http\Repositories;

use App\Models\NoteShare;
use Illuminate\Support\Facades\Auth;

class NoteShareRepository
{
    public function create(array $data)
    {
        return NoteShare::insert($data);
    }

    public function findByUser($userId)
    {
        return NoteShare::with('note.comments.user')
        ->with('note.user')
        ->where("shared_to_user_id", $userId)
        ->get();

    }

    public function deleteByNoteId(int $noteId)
    {
        return NoteShare::where('note_id', $noteId)->delete();
    }
}
