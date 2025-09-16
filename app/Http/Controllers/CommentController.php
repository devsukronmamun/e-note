<?php
namespace App\Http\Controllers;

use App\Http\Services\CommentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->middleware('auth');
        $this->commentService = $commentService;
    }

    public function store(Request $request, $noteId)
    {
        $this->commentService->addComment($noteId, Auth::id(), $request->content);
        return redirect()->back();
    }
}
