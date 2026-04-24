<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'budget' => ['required', 'numeric', 'min:0'],
            'player_ids' => ['required', 'array', 'size:11'],
            'player_ids.*' => ['required', 'integer', 'distinct', 'exists:players,id'],
        ];
    }
}
