<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\NoteService;
use App\Http\DTO\NoteDTO;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Note;
use Illuminate\Contracts\Cache\Store;
use Inertia\Inertia;

class NoteController extends Controller
{
    protected $noteService;

    public function __construct(NoteService $noteService)
    {
        $this->noteService = $noteService;
        $this->middleware('auth');

    }

    public function index(Request $request)
    {
        $notes = $this->noteService->getUserNotes(Auth::id(), $request->input('search'));
        return Inertia::render('Notes/Index', ['notes' => $notes]);
    }

    public function public()
    {
        $notes = $this->noteService->getPublicNotes();
        return Inertia::render('Notes/Index', [
            'notes' => $notes,
        ]);
    }

    public function shared()
    {
        $notes = $this->noteService->getSharedNotesForUser(Auth::id());
        return Inertia::render('Notes/SharedToMe', [
            'notes' => $notes,
        ]);
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);

        $noteData = $this->noteService->getNoteForShow($note->id);

        return Inertia::render('Notes/Show', ['note' => $noteData]);
    }

    public function store(StoreNoteRequest $request)
    {
        $dto = new NoteDTO(
            Auth::id(),
            $request->validated('title'),
            $request->validated('content'),
            $request->validated('is_public', false),
            $request->validated('shared_with_emails', [])
        );

        $this->noteService->createNote($dto);
        return redirect()->back();
    }

    public function edit(Note $note)
    {
        $this->authorize('update', $note);

        $note->load('shares.sharedTo');

        return Inertia::render('Notes/Edit', [
            'note' => $note,
        ]);
    }


    public function update(UpdateNoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);
        $dto = new NoteDTO(
            Auth::id(),
            $request->validated('title'),
            $request->validated('content'),
            $request->validated('is_public', false),
            $request->validated('shared_with_emails', [])
        );

        $this->noteService->updateNote($note, $dto);
        return redirect()->back();

        // return redirect()->route('notes.show', $note->id)->with('success', 'Note updated successfully.');

    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $this->noteService->deleteNote($note);

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }
}
