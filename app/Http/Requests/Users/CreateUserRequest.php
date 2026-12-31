<?php

namespace App\Http\Requests\Users;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', User::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255', Rule::unique('users', 'login')],
            'password' => ['required', 'string', 'min:6', 'max:255'],
            'role' => ['required', Rule::in($this->creatableRoles())],
            'last_name' => ['nullable', 'string', 'max:255'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'patronymic' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function creatableRoles(): array
    {
        $role = $this->user()?->role;

        $roles = match ($role) {
            UserRole::SuperAdmin => UserRole::cases(),
            UserRole::Admin => [UserRole::Manager, UserRole::Employee, UserRole::Observer],
            UserRole::Manager => [UserRole::Employee, UserRole::Observer],
            default => [],
        };

        return array_map(fn (UserRole $item) => $item->value, $roles);
    }
}
