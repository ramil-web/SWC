<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', Rule::in(['planned', 'in_progress', 'done'])],
            'due_date'    => ['nullable', 'date', 'after:today'],
            'user_id'     => ['required', 'exists:users,id'],
            'attachment'  => ['nullable', 'file', 'max:10240'],
        ];
    }
}
