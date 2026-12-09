<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import RegistrationFooter from '@/components/registration/RegistrationFooter.vue';

withDefaults(
    defineProps<{
        pageTitle: string;
        badge?: string;
        eyebrow?: string;
        title?: string;
        description?: string;
    }>(),
    {
        badge: 'HCP Registration',
        eyebrow: 'Welcome',
        title: 'Register your details',
        description:
            'Complete the form below to join our healthcare professional community.',
    },
);
</script>

<template>
    <div class="relative min-h-screen overflow-hidden bg-[#d9f4fa] font-inter">
        <Head :title="pageTitle">
            <link rel="preconnect" href="https://rsms.me/" />
            <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
            <link rel="preconnect" href="https://fonts.googleapis.com" />
            <link
                rel="preconnect"
                href="https://fonts.gstatic.com"
                crossorigin=""
            />
            <link
                rel="stylesheet"
                href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;700&family=Barlow+Semi+Condensed:wght@700&display=swap"
            />
        </Head>

        <img
            src="/images/registration/background.jpg"
            alt=""
            class="pointer-events-none absolute inset-0 size-full object-cover object-[30%_center] lg:object-bottom"
        />
        <div
            class="pointer-events-none absolute inset-0 bg-linear-to-r from-[rgba(1,44,57,0.03)] via-[rgba(0,39,51,0.04)] via-42% to-[rgba(0,37,48,0.5)]"
        />
        <div
            class="pointer-events-none absolute inset-x-0 bottom-0 h-[55%] bg-linear-to-t from-black/90 via-black/55 via-35% to-transparent"
        />

        <div class="relative mx-auto max-w-[1600px]">
            <div
                class="relative flex min-h-screen flex-col items-center gap-8 px-4 py-8 sm:px-8 lg:flex-row lg:items-center lg:justify-end lg:px-12 lg:py-10"
            >
                <img
                    src="/images/registration/headline.png"
                    alt="Saphnelo is indicated as an add-on therapy for the treatment of adult patients with moderate to severe, active autoantibody-positive SLE, despite standard therapy. The power of protection: aim for remission early."
                    class="w-full max-w-[667px] lg:absolute lg:top-[83px] lg:left-[9.2%] lg:w-[44%]"
                />

                <section
                    class="relative flex w-full max-w-[510px] shrink-0 flex-col rounded-[28px] border border-white/70 bg-white/95 p-6 shadow-[0px_28px_80px_0px_rgba(0,43,57,0.3)] backdrop-blur-[24px] sm:p-10"
                >
                    <header class="flex flex-col">
                        <div class="flex items-center justify-between gap-4">
                            <img
                                src="/images/registration/saphnelo-logo.svg"
                                alt="Saphnelo (anifrolumab)"
                                width="132"
                                height="52.25"
                                class="h-[52.25px] w-[132px]"
                            />
                            <span
                                class="rounded-full bg-[#e7f8fb] px-3 py-1.5 text-[10px] leading-[15px] font-bold tracking-[1.4px] whitespace-nowrap text-[#006176] uppercase"
                            >
                                {{ badge }}
                            </span>
                        </div>

                        <p
                            class="pt-5 text-xs leading-4 font-bold tracking-[2.16px] text-[#00a7c4] uppercase"
                        >
                            {{ eyebrow }}
                        </p>
                        <h1
                            class="pt-2 text-[30px] leading-[1.06] font-extrabold tracking-[-1.33px] text-[#004b5d] sm:text-[38px] sm:leading-[40.28px]"
                        >
                            {{ title }}
                        </h1>
                        <p class="pt-3 text-sm leading-6 text-[#52727a]">
                            {{ description }}
                        </p>
                    </header>

                    <slot />
                </section>
            </div>

            <RegistrationFooter />
        </div>
    </div>
</template>
