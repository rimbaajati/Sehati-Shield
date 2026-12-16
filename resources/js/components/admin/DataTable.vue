<script setup lang="ts">
import EmptyState from '@/components/admin/EmptyState.vue';

defineProps<{
    headers: string[];
    rowCount: number;
    emptyTitle?: string;
    emptyDescription?: string;
}>();
</script>

<template>
    <div class="sehati-card overflow-hidden">
        <div v-if="rowCount === 0" class="p-4">
            <EmptyState
                :title="emptyTitle ?? 'Belum ada data'"
                :description="emptyDescription"
            />
        </div>

        <div v-else class="overflow-x-auto">
            <!-- Tabel: >= 768px -->
            <table class="hidden w-full min-w-full text-left text-sm md:table">
                <thead class="bg-secondary/60">
                    <tr>
                        <th
                            v-for="header in headers"
                            :key="header"
                            scope="col"
                            class="px-3.5 py-2.5 text-xs font-bold tracking-wide text-foreground uppercase"
                        >
                            {{ header }}
                        </th>
                        <th
                            v-if="$slots.actions"
                            scope="col"
                            class="px-3.5 py-2.5 text-right text-xs font-bold tracking-wide text-foreground uppercase"
                        >
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <slot />
                </tbody>
            </table>

            <!-- Kartu bertumpuk: < 768px -->
            <div class="divide-y divide-border md:hidden">
                <slot name="cards" />
            </div>
        </div>

        <div
            v-if="$slots.pagination"
            class="border-t border-border bg-secondary/40 px-3.5 py-3"
        >
            <slot name="pagination" />
        </div>
    </div>
</template>
