<?php

namespace App\Http\Requests\DeviationReport;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'machine_id' => ['required','integer','exists:machines,id'],
            'time_deviation' => ['required','string'],
            'deviation' => ['required','string'],
            'scheduled_events' => ['required','string'],
            'reasons' => ['required','string'],
            'eliminations' => ['required','string'],
            'corrective_events' => ['required','string'],            
            'due_at' => ['nullable','date'],
            'note' => ['required','string'],
            'machine_user_ids' => ['nullable','array'],
            'machine_user_ids.*' => ['integer','exists:machine_users,id'],
                   
            
        ];
    }
}
