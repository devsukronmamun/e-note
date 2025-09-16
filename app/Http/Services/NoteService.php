<?php
namespace App\Http\Services;

use App\Http\Repositories\NoteRepository;
use App\Http\DTO\NoteDTO;
use App\Http\Repositories\NoteShareRepository;
use App\Http\Repositories\UserRepository;
use App\Models\Note;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class NoteService
{
    protected $noteRepo;
    protected $nsRepo;
    protected $userShareNote = array();
    protected $userRepo;

    public function __construct(NoteRepository $noteRepo, NoteShareRepository $nsRepo, UserRepository $userRepo)
    {
        $this->noteRepo = $noteRepo;
        $this->nsRepo = $nsRepo;
        $this->userRepo = $userRepo;
    }

    public function getNoteForShow(int $noteId)
    {
        $cacheKey = "note:{$noteId}";

        return Cache::store('redis')->remember($cacheKey, 3000, function () use ($noteId) {
            return $this->noteRepo->find($noteId);
        });
    }

    public function createNote(NoteDTO $dto)
    {
        try {
          DB::transaction(function () use($dto) {
            $note = $this->noteRepo->create([
                'user_id' => $dto->userId,
                'title' => $dto->title,
                'content' => $dto->content,
                'is_public' => $dto->isPublic,
            ]);

            $this->isShared($note->id, $dto);

            Cache::store('redis')->forget("user:{$dto->userId}:notes");

            if ($dto->isPublic) {
                Cache::store('redis')->forget('notes:public');
            }
          });

        } catch (\Exception $e) {
          Log::error($e);
          
          return "terjadi kesalahan pada system";
        }
    }

    public function updateNote(Note $note, NoteDTO $dto)
    {
        $wasPublic = $note->is_public;

        try {
            DB::transaction(function () use ($note, $dto, $wasPublic) {
                $this->noteRepo->update($note->id, [
                    'title' => $dto->title,
                    'content' => $dto->content,
                    'is_public' => $dto->isPublic,
                ]);

                Cache::store('redis')->forget("note:{$note->id}");
                Cache::store('redis')->forget("user:{$note->user_id}:notes");
                if ($wasPublic !== (bool) $dto->isPublic) {
                    Cache::store('redis')->forget('notes:public');
                }
                
                $this->nsRepo->deleteByNoteId($note->id);
                $this->isShared($note->id, $dto);
            });
        } catch (\Exception $e) {
            Log::error($e);
            return "terjadi kesalahan pada system";
        }
    }

    public function deleteNote(Note $note)
    {
        try {
            DB::transaction(function () use ($note) {
                Cache::store('redis')->forget("note:{$note->id}");
                Cache::store('redis')->forget("note:{$note->id}:comments");
                Cache::store('redis')->forget("user:{$note->user_id}:notes");
                if ($note->is_public) {
                    Cache::store('redis')->forget('notes:public');
                }

                $this->nsRepo->deleteByNoteId($note->id);
                $this->noteRepo->delete($note->id);
            });
        } catch (\Exception $e) {
            Log::error($e);
            return "terjadi kesalahan pada system";
        }
    }

    public function getUserNotes($userId, $search = null)
    {
        if ($search) {
            return $this->noteRepo->getUserNotes($userId, $search);
        }

        $cacheKey = "user:{$userId}:notes";

        return Cache::store('redis')->remember($cacheKey, 3000, function () use ($userId, $search) {
            return $this->noteRepo->getUserNotes($userId, $search);
        });
    }

    public function getPublicNotes()
    {
        $cacheKey = 'notes:public';

        return Cache::store('redis')->remember($cacheKey, 3000, function () {
            return $this->noteRepo->getPublicNotes();
        });
    }

    public function isShared(int $id, NoteDTO $dto)
    {

      if (!empty($dto->shared_with_emails) && !$dto->isPublic) {
            $findIdFromEmail = $this->userRepo->findIdFromEmail($dto->shared_with_emails);
            
            $noteShare = array_map(function ($email) use ($id) {
                return [
                    'note_id' => $id,
                    'shared_to_user_id' => $email['id'], // pakai array, bukan object
                ];
            }, $findIdFromEmail->toArray());

            return $this->nsRepo->create($noteShare);
      }

      return true;
    }

    public function getSharedNotesForUser($userId){
      return $this->nsRepo->findByUser($userId);
    }

    public function deleteAllUserNotes(User $user){
        $notes = $this->noteRepo->deleteByUserId($user->id);

    }
}
