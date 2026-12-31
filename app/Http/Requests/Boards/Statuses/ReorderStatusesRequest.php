<?php

namespace App\Http\Requests\Boards\Statuses;

use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;

class ReorderStatusesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('reorder', Status::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'order' => ['required', 'array', 'min:1'],
            'order.*' => ['integer', 'min:1'],
        ];
    }
}
