<script setup lang="ts">
import { Eye, EyeOff } from '@lucide/vue';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';

defineOptions({ inheritAttrs: false });

const props = withDefaults(
    defineProps<{
        id: string;
        label: string;
        error?: string;
        type?: string;
        passwordToggle?: boolean;
        autofocus?: boolean;
        helpText?: string;
        helpId?: string;
    }>(),
    {
        type: 'text',
        passwordToggle: false,
        autofocus: false,
    },
);

const showPassword = ref(false);

const inputType = computed(() => {
    if (!props.passwordToggle) {
        return props.type;
    }

    return showPassword.value ? 'text' : 'password';
});
</script>

<template>
    <div class="grid gap-1.5">
        <label :for="id" class="sr-only">{{ label }}</label>
        <div class="relative">
            <span
                class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-white"
                aria-hidden="true"
            >
                <slot name="icon" />
            </span>

            <input
                :id="id"
                v-focus="autofocus"
                :type="inputType"
                :aria-describedby="helpId"
                v-bind="$attrs"
                :class="[
                    'sehati-auth-pill-input h-11 w-full rounded-full border-2 border-[#111111] pl-11 text-sm font-semibold text-white shadow-[0_3px_0_rgba(17,17,17,0.28)] transition placeholder:text-white/90 focus-visible:ring-2 focus-visible:ring-[#f97316] focus-visible:ring-offset-2 focus-visible:outline-none',
                    passwordToggle ? 'pr-11' : 'pr-4',
                ]"
            />

            <button
                v-if="passwordToggle"
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center rounded-r-full pr-3.5 pl-2 text-white/85 transition hover:text-white focus-visible:ring-2 focus-visible:ring-white focus-visible:outline-none"
                :aria-label="
                    showPassword
                        ? 'Sembunyikan kata sandi'
                        : 'Tampilkan kata sandi'
                "
            >
                <EyeOff v-if="showPassword" class="size-4" />
                <Eye v-else class="size-4" />
            </button>
        </div>

        <p v-if="helpText && helpId" :id="helpId" class="sr-only">
            {{ helpText }}
        </p>

        <InputError :message="error" />
    </div>
</template>
