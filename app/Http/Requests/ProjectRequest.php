<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'tables' => 'required|array|min:1',
            'tables.*.name' => 'required|string|max:255',
            'tables.*.columns' => 'required|array|min:1',
            'tables.*.columns.*.name' => 'required|string|max:255',
            'tables.*.columns.*.data_type' => 'required|string|in:string,integer,float,boolean,date,datetime',
        ];
    }
}
