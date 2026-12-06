<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UnlockExportRequest extends FormRequest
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
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Determine whether the submitted password matches the configured export password.
     */
    public function hasValidPassword(): bool
    {
        $exportPassword = config('registration.export_password');

        if (! is_string($exportPassword) || $exportPassword === '') {
            return false;
        }

        return hash_equals($exportPassword, (string) $this->input('password'));
    }
}
