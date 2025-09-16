<?php
namespace App\Http\Repositories;

use App\Models\Comment;

class CommentRepository
{
    public function create(array $data)
    {
        return Comment::create($data);
    }

    public function getByNoteId($noteId)
    {
        return Comment::where('note_id', $noteId)->get();
    }
}
