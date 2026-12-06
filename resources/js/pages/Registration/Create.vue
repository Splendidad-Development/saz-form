<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { store } from '@/actions/App/Http/Controllers/HcpRegistrationController';
import FormField from '@/components/registration/FormField.vue';
import RegistrationShell from '@/components/registration/RegistrationShell.vue';
</script>

<template>
    <RegistrationShell page-title="HCP Registration">
        <Form
            v-bind="store.form()"
            class="grid grid-cols-1 gap-4 pt-7 sm:grid-cols-2"
            #default="{ errors, processing }"
        >
            <FormField
                id="first_name"
                name="first_name"
                label="First name"
                placeholder="Enter first name"
                autocomplete="given-name"
                :maxlength="100"
                :error="errors.first_name"
            />
            <FormField
                id="last_name"
                name="last_name"
                label="Last name"
                placeholder="Enter last name"
                autocomplete="family-name"
                :maxlength="100"
                :error="errors.last_name"
            />
            <FormField
                id="hospital"
                name="hospital"
                label="Hospital"
                placeholder="Enter hospital"
                autocomplete="organization"
                :maxlength="255"
                class="sm:col-span-2"
                :error="errors.hospital"
            />
            <FormField
                id="scfhs_number"
                name="scfhs_number"
                label="SCFHS number"
                placeholder="Enter scfhs number"
                autocomplete="off"
                :maxlength="50"
                :error="errors.scfhs_number"
            />
            <FormField
                id="phone_number"
                name="phone_number"
                type="tel"
                label="Phone number"
                placeholder="Enter phone number"
                autocomplete="tel"
                inputmode="tel"
                :maxlength="30"
                :error="errors.phone_number"
            />
            <FormField
                id="email"
                name="email"
                type="email"
                label="Email address"
                placeholder="Enter email address"
                autocomplete="email"
                inputmode="email"
                :maxlength="255"
                class="sm:col-span-2"
                :error="errors.email"
            />

            <div class="flex flex-col pt-1 sm:col-span-2">
                <label class="flex items-start gap-3">
                    <input
                        type="checkbox"
                        name="confirmation"
                        value="1"
                        required
                        :aria-invalid="errors.confirmation ? 'true' : undefined"
                        class="mt-0.5 size-3.5 shrink-0 accent-[#00667a]"
                    />
                    <span class="text-[11px] leading-4 text-[#67838a]">
                        I confirm that I am a healthcare professional and that
                        the information provided is accurate.
                    </span>
                </label>
                <p
                    v-if="errors.confirmation"
                    class="pt-1.5 text-[11px] leading-4 text-[#d13438]"
                >
                    {{ errors.confirmation }}
                </p>
            </div>

            <div class="pt-2 sm:col-span-2">
                <button
                    type="submit"
                    :disabled="processing"
                    class="flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#00667a] px-6 text-sm leading-5 font-bold text-white drop-shadow-[0px_9px_12px_rgba(0,102,122,0.25)] transition hover:bg-[#005869] focus-visible:ring-4 focus-visible:ring-[#00a7c4]/30 focus-visible:outline-none disabled:cursor-wait disabled:opacity-70"
                >
                    {{ processing ? 'Registering…' : 'Register' }}
                    <img
                        src="/images/registration/arrow-right.svg"
                        alt=""
                        width="16"
                        height="16"
                        class="size-4"
                    />
                </button>
            </div>
        </Form>
    </RegistrationShell>
</template>
