<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, reactive } from 'vue';
import { store } from '@/actions/App/Http/Controllers/HcpRegistrationController';
import FormField from '@/components/registration/FormField.vue';
import RegistrationShell from '@/components/registration/RegistrationShell.vue';
import {
    fieldMaxLengths,
    finalizeValue,
    registrationFields,
    sanitizeInput,
    validateField,
} from '@/lib/registrationValidation';
import type { RegistrationField } from '@/lib/registrationValidation';

type FieldConfig = {
    field: RegistrationField;
    label: string;
    placeholder: string;
    type?: string;
    autocomplete: string;
    autocapitalize?: string;
    inputmode?: 'text' | 'email' | 'tel';
    spansFullWidth?: boolean;
};

const fieldConfigs: FieldConfig[] = [
    {
        field: 'first_name',
        label: 'First name',
        placeholder: 'Enter first name',
        autocomplete: 'given-name',
        autocapitalize: 'words',
    },
    {
        field: 'last_name',
        label: 'Last name',
        placeholder: 'Enter last name',
        autocomplete: 'family-name',
        autocapitalize: 'words',
    },
    {
        field: 'hospital',
        label: 'Hospital',
        placeholder: 'Enter hospital',
        autocomplete: 'organization',
        autocapitalize: 'words',
        spansFullWidth: true,
    },
    {
        field: 'scfhs_number',
        label: 'SCFHS number',
        placeholder: 'Enter scfhs number',
        autocomplete: 'off',
        autocapitalize: 'characters',
    },
    {
        field: 'phone_number',
        label: 'Phone number',
        placeholder: 'Enter phone number',
        type: 'tel',
        autocomplete: 'tel',
        inputmode: 'tel',
    },
    {
        field: 'email',
        label: 'Email address',
        placeholder: 'Enter email address',
        type: 'email',
        autocomplete: 'email',
        autocapitalize: 'off',
        inputmode: 'email',
        spansFullWidth: true,
    },
];

const form = useForm({
    first_name: '',
    last_name: '',
    hospital: '',
    scfhs_number: '',
    phone_number: '',
    email: '',
    confirmation: false,
});

const touchedFields = reactive<Record<RegistrationField, boolean>>({
    first_name: false,
    last_name: false,
    hospital: false,
    scfhs_number: false,
    phone_number: false,
    email: false,
});

const clientErrors = computed(
    () =>
        Object.fromEntries(
            registrationFields.map((field) => [
                field,
                validateField(field, form[field]),
            ]),
        ) as Record<RegistrationField, string | null>,
);

const isReadyToSubmit = computed(
    () =>
        form.confirmation &&
        registrationFields.every((field) => clientErrors.value[field] === null),
);

function errorFor(field: RegistrationField): string | null {
    if (touchedFields[field] && clientErrors.value[field]) {
        return clientErrors.value[field];
    }

    return form.errors[field] ?? null;
}

function updateField(
    field: RegistrationField,
    value: string | undefined,
): void {
    form[field] = sanitizeInput(field, value ?? '');
    form.clearErrors(field);
}

function finalizeField(field: RegistrationField): void {
    form[field] = finalizeValue(field, form[field]);
    touchedFields[field] = true;
}

function submit(): void {
    registrationFields.forEach(finalizeField);

    if (!isReadyToSubmit.value || form.processing) {
        return;
    }

    form.submit(store());
}
</script>

<template>
    <RegistrationShell page-title="HCP Registration">
        <form
            class="grid grid-cols-1 gap-4 pt-7 sm:grid-cols-2"
            novalidate
            @submit.prevent="submit"
        >
            <FormField
                v-for="config in fieldConfigs"
                :id="config.field"
                :key="config.field"
                :name="config.field"
                :label="config.label"
                :placeholder="config.placeholder"
                :type="config.type"
                :autocomplete="config.autocomplete"
                :autocapitalize="config.autocapitalize"
                :inputmode="config.inputmode"
                :maxlength="fieldMaxLengths[config.field]"
                :model-value="form[config.field]"
                :error="errorFor(config.field)"
                :class="{ 'sm:col-span-2': config.spansFullWidth }"
                @update:model-value="updateField(config.field, $event)"
                @blur="finalizeField(config.field)"
            />

            <div class="flex flex-col pt-1 sm:col-span-2">
                <label class="flex cursor-pointer items-start gap-3">
                    <input
                        v-model="form.confirmation"
                        type="checkbox"
                        name="confirmation"
                        required
                        :aria-invalid="
                            form.errors.confirmation ? 'true' : undefined
                        "
                        class="mt-0.5 size-3.5 shrink-0 cursor-pointer accent-[#00667a]"
                        @change="form.clearErrors('confirmation')"
                    />
                    <span class="text-[11px] leading-4 text-[#67838a]">
                        I confirm that I am a healthcare professional and that
                        the information provided is accurate.
                    </span>
                </label>
                <p
                    v-if="form.errors.confirmation"
                    class="pt-1.5 text-[11px] leading-4 text-[#d13438]"
                >
                    {{ form.errors.confirmation }}
                </p>
            </div>

            <div class="pt-2 sm:col-span-2">
                <button
                    type="submit"
                    :disabled="!isReadyToSubmit || form.processing"
                    class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#00667a] px-6 text-sm leading-5 font-bold text-white drop-shadow-[0px_9px_12px_rgba(0,102,122,0.25)] transition hover:bg-[#005869] focus-visible:ring-4 focus-visible:ring-[#00a7c4]/30 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50 disabled:drop-shadow-none disabled:hover:bg-[#00667a]"
                >
                    {{ form.processing ? 'Registering…' : 'Register' }}
                    <img
                        src="/images/registration/arrow-right.svg"
                        alt=""
                        width="16"
                        height="16"
                        class="size-4"
                    />
                </button>
            </div>
        </form>
    </RegistrationShell>
</template>
