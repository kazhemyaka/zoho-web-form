<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreZohoDealAccountRequest extends FormRequest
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
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'deal_name' => ['required', 'string', 'max:255'],
            'deal_stage' => ['required', 'string', 'max:100'],
            'account_name' => ['required', 'string', 'max:255'],
            'account_website' => ['nullable', 'url', 'max:255'],
            'account_phone' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * Get custom validation messages for the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'deal_name.required' => 'Deal name is required.',
            'deal_stage.required' => 'Deal stage is required.',
            'account_name.required' => 'Account name is required.',
            'account_website.url' => 'Account website must be a valid URL.',
        ];
    }
}