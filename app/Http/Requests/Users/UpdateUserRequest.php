<?php

namespace App\Http\Requests\Users;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $target = $this->route('user');

        return $target instanceof User
            && ($this->user()?->can('update', $target) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User $target */
        $target = $this->route('user');

        return [
            'login' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'login')->ignore($target->id),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($target->id),
            ],
            'role' => ['required', Rule::in($this->manageableRoles())],
            'password' => ['nullable', 'string', 'min:6', 'max:255'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function manageableRoles(): array
    {
        $role = $this->user()?->role;

        if (! $role instanceof UserRole) {
            return [];
        }

        return array_map(fn (UserRole $item) => $item->value, $role->managedRoles());
    }
}
