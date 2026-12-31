<?php

namespace App\Http\Requests\Comments;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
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
            'commentable_type' => ['required', 'string', Rule::in(['card', 'board', 'project'])],
            'commentable_id' => ['required', 'integer', 'min:1'],
            'body' => ['required', 'string', 'max:10000'],
            'reply_to_id' => ['nullable', 'integer', 'min:1', 'exists:comments,id'],
            'file' => [
                'nullable',
                'file',
                'max:20480',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,png,jpg,jpeg,gif,zip,rar,7z',
            ],
        ];
    }
}
