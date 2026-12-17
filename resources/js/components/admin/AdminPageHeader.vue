<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';

defineProps<{
    title: string;
    headTitle?: string;
    description?: string;
    icon: CartoonIconName;
}>();
</script>

<template>
    <Head :title="headTitle ?? title" />

    <header
        class="sehati-card flex flex-wrap items-start justify-between gap-3 p-5 sm:p-6"
        data-test="admin-page-header"
    >
        <div class="min-w-0 space-y-1.5">
            <div class="flex flex-wrap items-center gap-2.5">
                <CartoonIcon :name="icon" size-class="size-6 shrink-0" />
                <h1 class="text-xl font-bold text-foreground">
                    {{ title }}
                </h1>
                <slot name="titleSuffix" />
            </div>

            <p
                v-if="description || $slots.description"
                class="text-sm leading-relaxed text-text-secondary"
            >
                <slot name="description">{{ description }}</slot>
            </p>
        </div>

        <div
            v-if="$slots.actions"
            class="flex shrink-0 flex-wrap items-center gap-2"
        >
            <slot name="actions" />
        </div>
    </header>
</template>
