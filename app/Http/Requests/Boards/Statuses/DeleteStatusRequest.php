<?php

namespace App\Http\Requests\Boards\Statuses;

use Illuminate\Foundation\Http\FormRequest;

class DeleteStatusRequest extends FormRequest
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
            'replacement_status_id' => ['nullable', 'integer', 'min:1', 'exists:statuses,id'],
            'status_id' => ['nullable', 'integer', 'min:1', 'exists:statuses,id'],
        ];
    }
}
