<?php

namespace App\Http\Requests\Cards\Checklists;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChecklistItemRequest extends FormRequest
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
            'text' => ['sometimes', 'required', 'string', 'max:2000'],
            'is_done' => ['sometimes', 'boolean'],
        ];
    }
}
