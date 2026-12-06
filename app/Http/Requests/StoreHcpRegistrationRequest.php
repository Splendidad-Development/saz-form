<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreHcpRegistrationRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'hospital' => ['required', 'string', 'max:255'],
            'scfhs_number' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/'],
            'phone_number' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-()]{7,20}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'confirmation' => ['accepted'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'scfhs_number.regex' => 'The SCFHS number may only contain letters, numbers and dashes.',
            'phone_number.regex' => 'Please enter a valid phone number.',
            'confirmation.accepted' => 'Please confirm that you are a healthcare professional.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'scfhs_number' => 'SCFHS number',
            'email' => 'email address',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => trim((string) $this->input('first_name')),
            'last_name' => trim((string) $this->input('last_name')),
            'hospital' => trim((string) $this->input('hospital')),
            'scfhs_number' => trim((string) $this->input('scfhs_number')),
            'phone_number' => trim((string) $this->input('phone_number')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }
}
