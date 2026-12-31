<?php

namespace App\Http\Requests\Boards\Cards;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCardRequest extends FormRequest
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
            'type' => ['required', Rule::in(['task', 'note'])],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status_id' => ['nullable', 'integer', 'min:1', 'exists:statuses,id'],
            'position' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
