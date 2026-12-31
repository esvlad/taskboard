<?php

namespace App\Http\Requests\Boards\Cards;

use Illuminate\Foundation\Http\FormRequest;

class MoveCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status_id' => ['required', 'integer', 'min:1', 'exists:statuses,id'],
            'position' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
