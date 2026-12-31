<?php

namespace App\Http\Requests\Projects\Files;

use App\Enums\UserRole;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFolderPermissionsRequest extends FormRequest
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
            'permissions' => [
                'required',
                'array',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_array($value)) {
                        return;
                    }

                    foreach (array_keys($value) as $role) {
                        if (UserRole::tryFrom((string) $role) === null) {
                            $fail('Недопустимая роль: '.$role);
                        }
                    }
                },
            ],
            'permissions.*' => ['boolean'],
        ];
    }
}
