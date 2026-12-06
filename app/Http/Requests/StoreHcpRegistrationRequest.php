<?php

namespace App\Http\Requests;

use Closure;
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
     * @return array<string, ValidationRule|Closure|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.\-]*$/u"],
            'last_name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.\-]*$/u"],
            'hospital' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\pL\pM\pN][\pL\pM\pN\s'.,&()\/\-]*$/u"],
            'scfhs_number' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[A-Z0-9][A-Z0-9\-]*$/'],
            'phone_number' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+?[0-9\s()\-]+$/',
                function (string $attribute, string $value, Closure $fail): void {
                    $digitCount = strlen((string) preg_replace('/\D/', '', $value));

                    if ($digitCount < 7 || $digitCount > 15) {
                        $fail('Please enter a valid phone number (7 to 15 digits).');
                    }
                },
            ],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/'],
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
            'first_name.regex' => 'Your first name may only contain letters, spaces, apostrophes, dots and dashes.',
            'last_name.regex' => 'Your last name may only contain letters, spaces, apostrophes, dots and dashes.',
            'hospital.regex' => 'Please enter a valid hospital name.',
            'scfhs_number.regex' => 'The SCFHS number may only contain letters, numbers and dashes.',
            'phone_number.regex' => 'Please enter a valid phone number (7 to 15 digits).',
            'email.regex' => 'Please enter a valid email address.',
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
     * Sanitize the input before it is validated.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => $this->cleanText($this->input('first_name')),
            'last_name' => $this->cleanText($this->input('last_name')),
            'hospital' => $this->toLatinDigits($this->cleanText($this->input('hospital'))),
            'scfhs_number' => mb_strtoupper((string) preg_replace('/\s+/u', '', $this->toLatinDigits($this->cleanText($this->input('scfhs_number'))))),
            'phone_number' => $this->toLatinDigits($this->cleanText($this->input('phone_number'))),
            'email' => mb_strtolower((string) preg_replace('/\s+/u', '', $this->toLatinDigits($this->cleanText($this->input('email'))))),
        ]);
    }

    /**
     * Strip markup and control characters, collapse whitespace and trim.
     */
    private function cleanText(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }

        $value = strip_tags((string) $value);
        $value = (string) preg_replace('/[\x{0000}-\x{0008}\x{000B}\x{000C}\x{000E}-\x{001F}\x{007F}]/u', '', $value);
        $value = (string) preg_replace('/\s+/u', ' ', $value);

        return trim($value);
    }

    /**
     * Convert Arabic-Indic digits (٠-٩ and ۰-۹) to Latin digits.
     */
    private function toLatinDigits(string $value): string
    {
        return strtr($value, [
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
        ]);
    }
}
