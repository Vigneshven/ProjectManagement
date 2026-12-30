<?php

namespace App\Http\Requests;

use App\Rules\ValidProjectDateRange;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
            'budget' => 'nullable|numeric|min:0|decimal:2',
            'start_date' => 'nullable|date',
            'end_date' => ['nullable', 'date', new ValidProjectDateRange($this->input('start_date'))],
            'users' => 'nullable|array',
            'users.*' => 'exists:users,id',
            'github_repo' => [
                'nullable',
                'url',
                'regex:/^https:\/\/github\.com\/[^\/]+\/[^\/]+\/?$/',
            ],
            'document' => 'nullable|file|mimes:pdf,doc,docx,txt|max:5120',
        ];
    }
}
