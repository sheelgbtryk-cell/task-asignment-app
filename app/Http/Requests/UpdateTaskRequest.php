<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Admin can update any task; the assignee can update their own task.
     */
    public function authorize(): bool
    {
        $task = $this->route('task');

        return $this->user() !== null
            && $task !== null
            && $this->user()->can('update', $task);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'nullable|in:pending,in_progress,completed',
            'priority' => 'nullable|in:low,medium,high',
            'due_date' => 'nullable|date',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'assigned_to.exists' => 'Selected user does not exist.',
            'attachment.mimes' => 'Attachment must be pdf, jpg, or png.',
        ];
    }
}
