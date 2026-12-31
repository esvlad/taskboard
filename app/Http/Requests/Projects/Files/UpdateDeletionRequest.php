<?php

namespace App\Http\Requests\Projects\Files;

use App\Enums\FileDeletionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeletionRequest extends FormRequest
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
            'status' => [
                'required',
                Rule::in([FileDeletionStatus::Approved->value, FileDeletionStatus::Rejected->value]),
            ],
        ];
    }
}
