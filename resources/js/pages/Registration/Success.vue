<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import RegistrationShell from '@/components/registration/RegistrationShell.vue';
import { home } from '@/routes';
</script>

<template>
    <RegistrationShell page-title="Registration received">
        <div
            class="flex min-h-[390px] flex-col items-center justify-center pt-7 text-center"
            role="status"
        >
            <div class="pb-5">
                <div
                    class="flex size-16 items-center justify-center rounded-full bg-[#e4f8f3]"
                >
                    <img
                        src="/images/registration/check.svg"
                        alt=""
                        width="32"
                        height="32"
                        class="size-8"
                    />
                </div>
            </div>
            <h2 class="text-2xl leading-8 font-extrabold text-[#004b5d]">
                Registration received
            </h2>
            <p class="max-w-[320px] pt-2 text-sm leading-6 text-[#52727a]">
                Thank you for registering. We’ll be in touch with you shortly.
            </p>
            <Link
                :href="home()"
                class="mt-7 text-sm leading-5 font-bold text-[#009eba] transition hover:text-[#00667a]"
            >
                Submit another response
            </Link>
        </div>
    </RegistrationShell>
</template>
