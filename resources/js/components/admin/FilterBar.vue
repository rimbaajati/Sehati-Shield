<script setup lang="ts">
defineProps<{
    classOptions?: { id: number; name: string }[];
    showDates?: boolean;
    showClass?: boolean;
}>();
</script>

<template>
    <form
        class="sehati-card flex flex-wrap items-end gap-3 p-4"
        @submit.prevent
    >
        <slot />
    </form>
</template>
