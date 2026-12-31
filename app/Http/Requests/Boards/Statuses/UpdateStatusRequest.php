<?php

namespace App\Http\Requests\Boards\Statuses;

use App\Enums\UserRole;
use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $status = $this->route('status');

        return $status instanceof Status
            && ($this->user()?->can('update', $status) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'hidden_for' => ['nullable', 'array'],
            'hidden_for.*' => [Rule::in(array_map(fn (UserRole $role) => $role->value, UserRole::cases()))],
            'position' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
