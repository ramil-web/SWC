<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['sometimes', Rule::in(['planned', 'in_progress', 'done'])],
            'due_date'    => ['nullable', 'date', 'after:today'],
            'user_id'     => ['sometimes', 'exists:users,id'],
            'attachment'  => ['nullable', 'file', 'max:10240'],
        ];
    }
}
