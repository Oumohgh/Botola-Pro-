<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'out_player_id' => ['required', 'integer', 'exists:players,id'],
            'in_player_id' => ['required', 'integer', 'different:out_player_id', 'exists:players,id'],
        ];
    }
}
