/**
 * Client-side sanitising and validation for the HCP registration form.
 *
 * These rules mirror StoreHcpRegistrationRequest on the server, which stays
 * the source of truth: everything here is re-checked when the form is posted.
 */

export const registrationFields = [
    'first_name',
    'last_name',
    'hospital',
    'scfhs_number',
    'phone_number',
    'email',
] as const;

export type RegistrationField = (typeof registrationFields)[number];

export type RegistrationValues = Record<RegistrationField, string>;

export const fieldMaxLengths: Record<RegistrationField, number> = {
    first_name: 100,
    last_name: 100,
    hospital: 255,
    scfhs_number: 50,
    phone_number: 20,
    email: 255,
};

const arabicIndicDigits = /[٠-٩۰-۹]/g;
const controlCharacters = /(?![\t\n\r])\p{Cc}/gu;
const htmlTags = /<[^>]*>?/g;

const notNameCharacters = /[^\p{L}\p{M}\s'.-]/gu;
const notHospitalCharacters = /[^\p{L}\p{M}\p{N}\s'.,&()/-]/gu;
const notScfhsCharacters = /[^A-Z0-9-]/g;
const notPhoneCharacters = /[^0-9+\s()-]/g;

const namePattern = /^[\p{L}\p{M}][\p{L}\p{M}\s'.-]*$/u;
const hospitalPattern = /^[\p{L}\p{M}\p{N}][\p{L}\p{M}\p{N}\s'.,&()/-]*$/u;
const scfhsPattern = /^[A-Z0-9][A-Z0-9-]*$/;
const phonePattern = /^\+?[0-9\s()-]+$/;
const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

/**
 * Convert Arabic-Indic digits (٠-٩ and ۰-۹) to Latin digits.
 */
function toLatinDigits(value: string): string {
    return value.replace(arabicIndicDigits, (digit) =>
        String((digit.charCodeAt(0) & 0x0f) % 10),
    );
}

/**
 * Remove markup and invisible control characters from any input.
 */
function stripUnsafeCharacters(value: string): string {
    return value.replace(htmlTags, '').replace(controlCharacters, '');
}

/**
 * Collapse runs of whitespace into single spaces and drop leading whitespace.
 */
function collapseWhitespace(value: string): string {
    return value.replace(/\s+/g, ' ').replace(/^\s+/, '');
}

/**
 * Clean a value while the user is typing.
 *
 * Trailing spaces are kept so people can type multi-word values; they are
 * removed by finalizeValue() when the field loses focus or is submitted.
 */
export function sanitizeInput(field: RegistrationField, value: string): string {
    const cleaned = stripUnsafeCharacters(value);
    let sanitized: string;

    switch (field) {
        case 'first_name':
        case 'last_name':
            sanitized = collapseWhitespace(
                cleaned.replace(notNameCharacters, ''),
            );
            break;
        case 'hospital':
            sanitized = collapseWhitespace(
                toLatinDigits(cleaned).replace(notHospitalCharacters, ''),
            );
            break;
        case 'scfhs_number':
            sanitized = toLatinDigits(cleaned)
                .toUpperCase()
                .replace(notScfhsCharacters, '');
            break;
        case 'phone_number':
            sanitized = collapseWhitespace(
                toLatinDigits(cleaned).replace(notPhoneCharacters, ''),
            ).replace(/(?!^)\+/g, '');
            break;
        case 'email':
            sanitized = toLatinDigits(cleaned).replace(/\s/g, '').toLowerCase();
            break;
    }

    return sanitized.slice(0, fieldMaxLengths[field]);
}

/**
 * Fully clean a value before validating or submitting it.
 */
export function finalizeValue(field: RegistrationField, value: string): string {
    return sanitizeInput(field, value).trim();
}

/**
 * Return the validation message for a field, or null when it is valid.
 */
export function validateField(
    field: RegistrationField,
    rawValue: string,
): string | null {
    const value = finalizeValue(field, rawValue);

    switch (field) {
        case 'first_name':
        case 'last_name': {
            const label = field === 'first_name' ? 'first name' : 'last name';

            if (value === '') {
                return `Please enter your ${label}.`;
            }

            if (value.length < 2) {
                return `Your ${label} must be at least 2 characters.`;
            }

            return namePattern.test(value)
                ? null
                : `Your ${label} may only contain letters, spaces, apostrophes, dots and dashes.`;
        }
        case 'hospital':
            if (value === '') {
                return 'Please enter your hospital.';
            }

            if (value.length < 2) {
                return 'The hospital name must be at least 2 characters.';
            }

            return hospitalPattern.test(value)
                ? null
                : 'Please enter a valid hospital name.';
        case 'scfhs_number':
            if (value === '') {
                return 'Please enter your SCFHS number.';
            }

            if (value.length < 4) {
                return 'The SCFHS number must be at least 4 characters.';
            }

            return scfhsPattern.test(value)
                ? null
                : 'The SCFHS number may only contain letters, numbers and dashes.';
        case 'phone_number': {
            if (value === '') {
                return 'Please enter your phone number.';
            }

            const digitCount = value.replace(/\D/g, '').length;

            return phonePattern.test(value) &&
                digitCount >= 7 &&
                digitCount <= 15
                ? null
                : 'Please enter a valid phone number (7 to 15 digits).';
        }
        case 'email':
            if (value === '') {
                return 'Please enter your email address.';
            }

            return emailPattern.test(value)
                ? null
                : 'Please enter a valid email address.';
    }
}
