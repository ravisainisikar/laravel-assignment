<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TimeLogRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'work_date' => 'required|date|before_or_equal:today',
            'tasks' => 'required|array|min:1',
            'tasks.*.project_id' => 'required',
            'tasks.*.task_description' => 'required|max:255',
            'tasks.*.time' => 'required'
        ];
    }

    /**
     * Custom messages
     */
    public function messages(): array
    {
        return [
            'tasks.required' => 'Please add at least one task.',
            'tasks.min' => 'Please add at least one task.',
            'tasks.*.project_id.required' => 'Please select a project.',
            'tasks.*.task_description.required' => 'Task description is required.',
            'tasks.*.task_description.max' => 'Task description cannot exceed 255 characters.',
            'tasks.*.time.required' => 'Task hours are required.',
            'work_date.required' => 'Please select a work date.',
            'work_date.before_or_equal' => 'Future dates are not allowed.'
        ];
    }

    /**
     * Custom field names
     */
    public function attributes(): array
    {
        return [
            'tasks.*.project_id' => 'project',
            'tasks.*.task_description' => 'task description',
            'tasks.*.time' => 'task hours'
        ];
    }
}
