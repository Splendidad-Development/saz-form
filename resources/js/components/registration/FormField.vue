<script setup lang="ts">
import { cn } from '@/lib/utils';

withDefaults(
    defineProps<{
        id: string;
        name: string;
        label: string;
        placeholder?: string;
        type?: string;
        autocomplete?: string;
        autocapitalize?: string;
        inputmode?:
            | 'text'
            | 'email'
            | 'tel'
            | 'numeric'
            | 'decimal'
            | 'search'
            | 'url'
            | 'none';
        maxlength?: number;
        error?: string | null;
        required?: boolean;
    }>(),
    {
        type: 'text',
        required: true,
    },
);

const model = defineModel<string>();

const emit = defineEmits<{
    blur: [];
}>();

function handleInput(event: Event): void {
    const input = event.target as HTMLInputElement;
    model.value = input.value;

    // Keep the DOM in sync when the parent sanitises the value it receives.
    queueMicrotask(() => {
        if (model.value !== undefined && input.value !== model.value) {
            input.value = model.value;
        }
    });
}
</script>

<template>
    <div class="flex flex-col">
        <label
            :for="id"
            class="pb-1.5 text-xs leading-4 font-bold text-[#214f5a]"
        >
            {{ label }}
        </label>
        <input
            :id="id"
            :name="name"
            :type="type"
            :value="model"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :autocapitalize="autocapitalize"
            :inputmode="inputmode"
            :maxlength="maxlength"
            :required="required"
            :aria-invalid="error ? 'true' : undefined"
            :aria-describedby="error ? `${id}-error` : undefined"
            :class="
                cn(
                    'h-12 w-full rounded-xl border border-[#c9dfe4] bg-white px-4 text-sm text-[#004b5d] transition outline-none placeholder:text-[#91a9ae] focus:border-[#00a7c4] focus:ring-4 focus:ring-[#00a7c4]/15',
                    error &&
                        'border-[#e5484d] focus:border-[#e5484d] focus:ring-[#e5484d]/15',
                )
            "
            @input="handleInput"
            @blur="emit('blur')"
        />
        <p
            v-if="error"
            :id="`${id}-error`"
            class="pt-1.5 text-[11px] leading-4 text-[#d13438]"
        >
            {{ error }}
        </p>
    </div>
</template>
