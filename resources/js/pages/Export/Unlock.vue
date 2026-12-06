<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { unlock } from '@/actions/App/Http/Controllers/RegistrationExportController';
import FormField from '@/components/registration/FormField.vue';
import RegistrationShell from '@/components/registration/RegistrationShell.vue';
</script>

<template>
    <RegistrationShell
        page-title="Export registrations"
        badge="Restricted"
        eyebrow="Data export"
        title="Export registrations"
        description="Enter the export password to view and download the registered HCP data."
    >
        <Form
            v-bind="unlock.form()"
            reset-on-error
            class="flex flex-col gap-4 pt-7"
            #default="{ errors, processing }"
        >
            <FormField
                id="password"
                name="password"
                type="password"
                label="Password"
                placeholder="Enter password"
                autocomplete="current-password"
                :error="errors.password"
            />

            <button
                type="submit"
                :disabled="processing"
                class="mt-2 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#00667a] px-6 text-sm leading-5 font-bold text-white drop-shadow-[0px_9px_12px_rgba(0,102,122,0.25)] transition hover:bg-[#005869] focus-visible:ring-4 focus-visible:ring-[#00a7c4]/30 focus-visible:outline-none disabled:cursor-wait disabled:opacity-70"
            >
                {{ processing ? 'Checking…' : 'Unlock' }}
                <img
                    src="/images/registration/arrow-right.svg"
                    alt=""
                    width="16"
                    height="16"
                    class="size-4"
                />
            </button>
        </Form>
    </RegistrationShell>
</template>
