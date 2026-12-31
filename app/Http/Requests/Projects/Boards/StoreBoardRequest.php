<?php

namespace App\Http\Requests\Projects\Boards;

use App\Models\Board;
use Illuminate\Foundation\Http\FormRequest;

class StoreBoardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Board::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'settings' => ['nullable', 'array'],
            'settings.employees_can_manage_cards' => ['nullable', 'boolean'],
        ];
    }
}
