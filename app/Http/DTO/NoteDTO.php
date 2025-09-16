<?php 
namespace App\Http\DTO;

class NoteDTO
{
    public $userId;
    public $title;
    public $content;
    public $isPublic;
    public $shared_with_emails;

    public function __construct($userId, $title, $content, $isPublic = false, $shared_with_emails = [])
    {
        $this->userId = $userId;
        $this->title = $title;
        $this->content = $content;
        $this->isPublic = $isPublic;
        $this->shared_with_emails = $shared_with_emails;
    }
}
