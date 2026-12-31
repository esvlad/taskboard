<?php

namespace App\Http\Requests\Boards\Cards;

use Illuminate\Foundation\Http\FormRequest;

class ReorderCardsRequest extends FormRequest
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
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['integer', 'min:1'],
        ];
    }
}
