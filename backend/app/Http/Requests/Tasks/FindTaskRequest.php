<?php

namespace App\Http\Requests\Tasks;

use Illuminate\Foundation\Http\FormRequest;

final class FindTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'taskId' => 'required|uuid',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'taskId' => $this->route('task_id'),
        ]);
    }
}
