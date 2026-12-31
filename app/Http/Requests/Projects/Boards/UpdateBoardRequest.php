<?php

namespace App\Http\Requests\Projects\Boards;

use App\Models\Board;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBoardRequest extends FormRequest
{
    public function authorize(): bool
    {
        $board = $this->route('board');

        return $board instanceof Board
            && ($this->user()?->can('update', $board) ?? false);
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
