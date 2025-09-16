<?php
namespace App\Http\Repositories;

use App\Models\Note;
use App\Models\User;

class UserRepository
{
    public function findIdFromEmail(array $emails)
    {
        return User::whereIn('email', $emails)->get();
    }

}
