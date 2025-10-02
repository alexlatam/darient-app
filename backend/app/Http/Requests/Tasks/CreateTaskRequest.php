<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

class CreateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => 'required|string|uuid',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'nullable|string|in:pending,in_progress,completed',
        ];
    }
}
