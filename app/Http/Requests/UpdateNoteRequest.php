<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'content' => ['required', 'string'],
            'is_public' => ['required', 'boolean'],
            'shared_with_emails'   => ['nullable', 'array'],
            'shared_with_emails.*' => ['bail', 'required_with:shared_with_emails','distinct', 'email', 'max:255', Rule::exists(User::class, 'email')],
        ];
    }
}
