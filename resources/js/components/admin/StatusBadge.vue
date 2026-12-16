<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        tone?: 'done' | 'active' | 'locked' | 'warning' | 'danger' | 'info';
        label: string;
    }>(),
    { tone: 'locked' },
);

const classes = computed(() => {
    switch (props.tone) {
        case 'done':
            return 'border-status-done-border bg-status-done-bg text-status-done-text';
        case 'active':
            return 'border-status-active-border bg-status-active-bg text-status-active-text';
        case 'warning':
            return 'border-warning-border bg-warning-bg text-warning-text';
        case 'danger':
            return 'border-danger-border bg-danger-bg text-danger-text';
        case 'info':
            return 'border-info-border bg-info-bg text-info-text';
        default:
            return 'border-status-locked-border bg-status-locked-bg text-status-locked-text';
    }
});
</script>

<template>
    <span
        :class="[
            'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap',
            classes,
        ]"
    >
        {{ label }}
    </span>
</template>
