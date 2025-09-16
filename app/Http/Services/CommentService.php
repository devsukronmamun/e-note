<?php
namespace App\Http\Services;

use App\Http\Repositories\CommentRepository;
use Illuminate\Support\Facades\Cache;

class CommentService
{
    protected $commentRepo;

    public function __construct(CommentRepository $commentRepo)
    {
        $this->commentRepo = $commentRepo;
    }

    public function addComment($noteId, $userId, $content)
    {
        $comment = $this->commentRepo->create([
            'note_id' => $noteId,
            'user_id' => $userId,
            'content' => $content
        ]);

        $comments = $this->commentRepo->getByNoteId($noteId);
        Cache::store('redis')->forget("note:{$noteId}");
        Cache::store('redis')->put("note:{$noteId}:comments", json_encode($comments), 3000);


        return $comment;
    }
}
