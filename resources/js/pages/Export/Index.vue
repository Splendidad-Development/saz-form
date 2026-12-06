<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    download,
    lock,
} from '@/actions/App/Http/Controllers/RegistrationExportController';

type Registration = {
    id: number;
    first_name: string;
    last_name: string;
    hospital: string;
    scfhs_number: string;
    phone_number: string;
    email: string;
    registered_at: string | null;
};

type PaginatedRegistrations = {
    data: Registration[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

defineProps<{
    totalRegistrations: number;
    registrations: PaginatedRegistrations;
}>();
</script>

<template>
    <div class="min-h-screen bg-[#f2f9fa] font-inter text-[#004b5d]">
        <Head title="Export registrations">
            <link rel="preconnect" href="https://rsms.me/" />
            <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
        </Head>

        <header class="border-b border-[#d7e9ed] bg-white">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-8"
            >
                <img
                    src="/images/registration/saphnelo-logo.svg"
                    alt="Saphnelo (anifrolumab)"
                    width="132"
                    height="52.25"
                    class="h-[52.25px] w-[132px]"
                />
                <Link
                    :href="lock()"
                    as="button"
                    class="rounded-xl border border-[#c9dfe4] px-4 py-2 text-sm font-bold text-[#214f5a] transition hover:bg-[#e7f8fb]"
                >
                    Lock
                </Link>
            </div>
        </header>

        <main class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-8 sm:px-8">
            <div
                class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"
            >
                <div>
                    <p
                        class="text-xs leading-4 font-bold tracking-[2.16px] text-[#00a7c4] uppercase"
                    >
                        Data export
                    </p>
                    <h1
                        class="pt-2 text-3xl font-extrabold tracking-[-1px] text-[#004b5d]"
                    >
                        HCP registrations
                    </h1>
                    <p class="pt-1 text-sm text-[#52727a]">
                        {{ totalRegistrations.toLocaleString() }}
                        {{
                            totalRegistrations === 1
                                ? 'registration'
                                : 'registrations'
                        }}
                        in total.
                    </p>
                </div>
                <a
                    :href="download.url()"
                    class="flex h-12 items-center justify-center gap-2 rounded-xl bg-[#00667a] px-6 text-sm font-bold text-white drop-shadow-[0px_9px_12px_rgba(0,102,122,0.25)] transition hover:bg-[#005869]"
                    :class="{
                        'pointer-events-none opacity-50':
                            totalRegistrations === 0,
                    }"
                    :aria-disabled="totalRegistrations === 0"
                >
                    Download Excel
                </a>
            </div>

            <div
                class="overflow-hidden rounded-2xl border border-[#d7e9ed] bg-white shadow-[0px_8px_24px_0px_rgba(0,43,57,0.06)]"
            >
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead
                            class="bg-[#e7f8fb] text-[11px] font-bold tracking-[1px] text-[#006176] uppercase"
                        >
                            <tr>
                                <th class="px-4 py-3 whitespace-nowrap">#</th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    Name
                                </th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    Hospital
                                </th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    SCFHS number
                                </th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    Phone
                                </th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    Email
                                </th>
                                <th class="px-4 py-3 whitespace-nowrap">
                                    Registered
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#edf5f7]">
                            <tr
                                v-for="registration in registrations.data"
                                :key="registration.id"
                                class="text-[#214f5a]"
                            >
                                <td class="px-4 py-3 text-[#91a9ae]">
                                    {{ registration.id }}
                                </td>
                                <td
                                    class="px-4 py-3 font-semibold whitespace-nowrap"
                                >
                                    {{ registration.first_name }}
                                    {{ registration.last_name }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ registration.hospital }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ registration.scfhs_number }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ registration.phone_number }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ registration.email }}
                                </td>
                                <td
                                    class="px-4 py-3 whitespace-nowrap text-[#52727a]"
                                >
                                    {{ registration.registered_at }}
                                </td>
                            </tr>
                            <tr v-if="registrations.data.length === 0">
                                <td
                                    colspan="7"
                                    class="px-4 py-12 text-center text-[#67838a]"
                                >
                                    No registrations yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    v-if="registrations.last_page > 1"
                    class="flex items-center justify-between gap-4 border-t border-[#edf5f7] px-4 py-3 text-sm text-[#52727a]"
                >
                    <span>
                        Showing {{ registrations.from }}–{{
                            registrations.to
                        }}
                        of {{ registrations.total }}
                    </span>
                    <div class="flex gap-2">
                        <Link
                            v-if="registrations.prev_page_url"
                            :href="registrations.prev_page_url"
                            preserve-scroll
                            class="rounded-lg border border-[#c9dfe4] px-3 py-1.5 font-semibold text-[#214f5a] hover:bg-[#e7f8fb]"
                        >
                            Previous
                        </Link>
                        <Link
                            v-if="registrations.next_page_url"
                            :href="registrations.next_page_url"
                            preserve-scroll
                            class="rounded-lg border border-[#c9dfe4] px-3 py-1.5 font-semibold text-[#214f5a] hover:bg-[#e7f8fb]"
                        >
                            Next
                        </Link>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
