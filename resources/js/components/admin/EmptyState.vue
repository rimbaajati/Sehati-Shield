<script setup lang="ts">
defineProps<{
    title: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="rounded-xl border border-dashed border-border bg-secondary/40 px-4 py-8 text-center"
        data-test="admin-empty"
    >
        <p class="text-sm font-semibold text-foreground">{{ title }}</p>
        <p v-if="description" class="mt-1 text-xs text-muted-foreground">
            {{ description }}
        </p>
        <slot />
    </div>
</template>
