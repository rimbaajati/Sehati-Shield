<script setup lang="ts">
import CartoonIcon from '@/components/CartoonIcon.vue';
import type { CartoonIconName } from '@/components/CartoonIcon.vue';

withDefaults(
    defineProps<{
        label: string;
        value: number | string;
        hint?: string;
        icon?: CartoonIconName;
        tone?: 'primary' | 'info' | 'done' | 'warning';
    }>(),
    { icon: 'chart', tone: 'primary' },
);
</script>

<template>
    <div class="sehati-card space-y-1.5 p-4" :data-test="`stat-${label}`">
        <div class="flex items-center gap-2">
            <CartoonIcon :name="icon" size-class="size-5" />
            <p
                class="text-xs font-semibold tracking-wide text-muted-foreground uppercase"
            >
                {{ label }}
            </p>
        </div>
        <p class="font-display text-2xl font-bold text-foreground">
            {{ value }}
        </p>
        <p v-if="hint" class="text-xs text-muted-foreground">{{ hint }}</p>
    </div>
</template>
