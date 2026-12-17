<script setup lang="ts">
import CartoonIcon from '@/components/CartoonIcon.vue';

withDefaults(
    defineProps<{
        confirmingDelete: boolean;
        editLabel?: string;
        deleteLabel?: string;
        editTestId?: string;
        deleteTestId?: string;
    }>(),
    {
        editLabel: 'Edit',
        deleteLabel: 'Hapus',
    },
);

defineEmits<{
    edit: [];
    requestDelete: [];
    confirmDelete: [];
    cancelDelete: [];
}>();
</script>

<template>
    <div class="inline-flex items-center gap-1.5">
        <button
            type="button"
            class="inline-flex size-10 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-[#fef3c7] shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-[#fde68a] active:translate-y-[1px] active:shadow-none"
            :aria-label="editLabel"
            :title="editLabel"
            :data-test="editTestId"
            @click="$emit('edit')"
        >
            <CartoonIcon name="pencil" size-class="size-5" />
        </button>

        <button
            v-if="!confirmingDelete"
            type="button"
            class="inline-flex size-10 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-[#ffe4e6] shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-[#fecdd3] active:translate-y-[1px] active:shadow-none"
            :aria-label="deleteLabel"
            :title="deleteLabel"
            :data-test="deleteTestId"
            @click="$emit('requestDelete')"
        >
            <CartoonIcon name="trash" size-class="size-5" />
        </button>

        <template v-else>
            <button
                type="button"
                class="inline-flex size-10 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-[#e11d48] shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-[#be123c] active:translate-y-[1px] active:shadow-none"
                aria-label="Konfirmasi hapus"
                title="Yakin hapus?"
                @click="$emit('confirmDelete')"
            >
                <CartoonIcon name="check" size-class="size-5" />
            </button>
            <button
                type="button"
                class="inline-flex size-10 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-[#fff9ec] shadow-[0_2px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary active:translate-y-[1px] active:shadow-none"
                aria-label="Batal hapus"
                title="Batal"
                @click="$emit('cancelDelete')"
            >
                <CartoonIcon name="close" size-class="size-5" />
            </button>
        </template>
    </div>
</template>
