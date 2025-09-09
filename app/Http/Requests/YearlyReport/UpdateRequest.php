<?php

namespace App\Http\Requests\YearlyReport;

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
            'data_time' => ['required','date'],
            'complited_works' => ['required','string'],
            'machine_user_ids' => ['nullable','array'],
            'machine_user_ids.*' => ['integer','exists:machine_users,id'],
                              
        ];
    }
}
