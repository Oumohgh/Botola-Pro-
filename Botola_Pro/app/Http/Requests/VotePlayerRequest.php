<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VotePlayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'match_id' => ['required', 'integer', 'exists:matches,id'],
            'player_id' => ['required', 'integer', 'exists:players,id'],
        ];
    }
}
