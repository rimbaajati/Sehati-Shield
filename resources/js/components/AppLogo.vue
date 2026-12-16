<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        variant?: 'mark' | 'full';
        alt?: string;
    }>(),
    {
        variant: 'mark',
        alt: 'SEHATI',
    },
);

const src = computed(() =>
    props.variant === 'full'
        ? '/storage/images/sehati-logo-full.png'
        : '/storage/images/sehati-logo-mark.png',
);
</script>

<template>
    <img :src="src" :alt="alt" decoding="async" />
</template>
