<?php
namespace App\Http\Repositories;

use App\Models\Note;

class NoteRepository
{
    public function create(array $data)
    {
        return Note::create($data);
    }

    public function find($id)
    {
        return Note::with('user', 'comments.user', 'shares.sharedTo')
        ->where("is_deleted", false)
        ->find($id);

    }

    public function getUserNotes($userId, $search = null)
    {
        return Note::with('user')
            ->withCount('comments')
            ->where('user_id', $userId)
            ->where('is_deleted', false)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();
    }

    public function getPublicNotes()
    {
        return Note::with('user')
            ->withCount('comments')
            ->where('is_public', true)
            ->where('is_deleted', false)
            ->latest()
            ->get();
    }

    public function update($id, array $data)
    {
        return Note::where("id", $id)->update($data);
    }

    public function delete($id)
    {
        return Note::where("id", $id)->update(["is_deleted" => true]);
    }

    public function deleteByUserId($userId){
        return Note::where("user_id", $userId)->update(["is_deleted" => true]);
    }
}
