<?php

namespace App\Http\Requests\DailyReport;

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
            'number' => ['nullable','integer'],
            'diviation' => ['required','string'],
            'date' => ['nullable','date'],
            'elimination' => ['required','string'],
            
            'repair_duration' => ['nullable','string','max:100'],
            'downtime_duration' => ['nullable','string','max:100'],
        ];
    }
}
