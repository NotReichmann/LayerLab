<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePrintQuoteRequest extends FormRequest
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
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        return [
            'region_code' => ['required', 'string', Rule::exists('print_regions', 'code')->where('is_active', true)],
            'print_model_id' => ['nullable', 'integer', 'exists:print_models,id'],
            'model_name' => ['required_without:print_model_id', 'nullable', 'string', 'max:120'],
            'material_code' => ['required', 'string', Rule::in(['pla', 'petg', 'resin', 'nylon'])],
            'quantity' => ['required', 'integer', 'between:1,25'],
        ];
    }
}
