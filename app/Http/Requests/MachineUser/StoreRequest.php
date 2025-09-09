<?php

namespace App\Http\Requests\MachineUser;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            
                'machine_ids' => ['required', 'array', 'min:1'],
                'machine_ids.*' => ['integer', 'exists:machines,id'],
                'category_ids' => ['required', 'array'],
                'category_ids.*' => ['array'],
                'category_ids.*.*' => ['integer', 'exists:access_categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'position' => ['required', 'string', 'max:255'],
                'department' => ['required', 'string', 'max:255'],
                  
            
        ];
    }
}
