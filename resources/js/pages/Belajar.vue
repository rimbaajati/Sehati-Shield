<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Clock } from '@lucide/vue';
import { ref } from 'vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { beranda } from '@/routes';
import type { ModuleJourneyItem } from '@/types/journey';

defineProps<{
    locked: boolean;
    lockedReason: string | null;
    modules: ModuleJourneyItem[];
}>();

const expandedLockedModule = ref<number | null>(null);

const toggleLockedModule = (moduleNumber: number) => {
    expandedLockedModule.value =
        expandedLockedModule.value === moduleNumber ? null : moduleNumber;
};
</script>

<template>
    <Head title="Belajar 5 Modul" />

    <div class="space-y-5">
        <header class="sehati-card space-y-1.5 p-5 sm:p-6">
            <div class="flex items-center gap-2.5">
                <CartoonIcon name="book" size-class="size-6" />
                <h1 class="text-xl font-bold text-foreground">
                    Belajar 5 Modul
                </h1>
            </div>
            <p class="text-sm text-text-secondary">
                Pelajari materi pencegahan kanker serviks secara bertahap, modul
                demi modul.
            </p>
        </header>

        <section
            v-if="locked"
            class="sehati-card space-y-4 border-status-locked-border bg-status-locked-bg/80 p-6 text-center"
            data-test="belajar-locked-state"
        >
            <div
                class="mx-auto flex size-12 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card"
                aria-hidden="true"
            >
                <CartoonIcon name="lock" size-class="size-7" />
            </div>
            <div class="space-y-1.5">
                <h2 class="text-base font-semibold text-foreground">
                    Modul Belajar Belum Terbuka
                </h2>
                <p class="text-sm leading-relaxed text-text-secondary">
                    {{ lockedReason }}
                </p>
            </div>
            <div class="pt-1">
                <Link
                    :href="beranda()"
                    class="sehati-btn-primary inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                >
                    <ArrowLeft class="size-4" aria-hidden="true" />
                    <span>Kembali ke Beranda</span>
                </Link>
            </div>
        </section>

        <section v-else class="space-y-3" aria-label="Daftar 5 modul belajar">
            <article
                v-for="mod in modules"
                :key="mod.number"
                :class="[
                    'rounded-[var(--radius-card)] border p-4 transition',
                    mod.status === 'selesai'
                        ? 'border-status-done-border bg-status-done-bg/60'
                        : mod.status === 'berjalan'
                          ? 'border-status-active-border bg-card shadow-[var(--shadow-card)]'
                          : 'border-status-locked-border bg-status-locked-bg/80',
                ]"
                :data-test="`module-item-${mod.number}`"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <div
                            :class="[
                                'flex size-11 shrink-0 items-center justify-center rounded-xl border text-sm font-bold',
                                mod.status === 'selesai'
                                    ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                    : mod.status === 'berjalan'
                                      ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                      : 'border-status-locked-border bg-card text-status-locked-text',
                            ]"
                            aria-hidden="true"
                        >
                            <CartoonIcon
                                v-if="mod.status === 'selesai'"
                                name="check"
                                size-class="size-6"
                            />
                            <CartoonIcon
                                v-else-if="mod.status === 'terkunci'"
                                name="lock"
                                size-class="size-5"
                            />
                            <span v-else>{{ mod.number }}</span>
                        </div>

                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    :class="[
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold',
                                        mod.status === 'selesai'
                                            ? 'border-status-done-border bg-status-done-bg text-status-done-text'
                                            : mod.status === 'berjalan'
                                              ? 'border-status-active-border bg-status-active-bg text-status-active-text'
                                              : 'border-status-locked-border bg-card text-status-locked-text',
                                    ]"
                                >
                                    {{
                                        mod.status === 'selesai'
                                            ? 'Selesai'
                                            : mod.status === 'berjalan'
                                              ? 'Berjalan'
                                              : 'Terkunci'
                                    }}
                                </span>

                                <span
                                    class="inline-flex items-center gap-1 text-xs text-text-muted"
                                    :data-test="`module-duration-${mod.number}`"
                                >
                                    <Clock
                                        class="size-3.5"
                                        aria-hidden="true"
                                    />
                                    <span
                                        >{{ mod.durasiBacaMenit }} menit
                                        baca</span
                                    >
                                </span>
                            </div>

                            <h2 class="text-base font-semibold text-foreground">
                                Modul {{ mod.number }}: {{ mod.title }}
                            </h2>

                            <div
                                class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-text-secondary"
                            >
                                <span
                                    v-if="
                                        mod.status === 'berjalan' &&
                                        mod.jumlahKartu > 0
                                    "
                                    :data-test="`module-position-${mod.number}`"
                                >
                                    Kartu {{ mod.posisi }} dari
                                    {{ mod.jumlahKartu }}
                                </span>

                                <span
                                    v-if="mod.skorTerbaik !== null"
                                    class="font-medium text-status-done-text"
                                    :data-test="`module-best-score-${mod.number}`"
                                >
                                    Skor terbaikmu: {{ mod.skorTerbaik }} dari
                                    {{ mod.jumlahSoal }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <Link
                            v-if="mod.status !== 'terkunci'"
                            :href="mod.href"
                            :class="[
                                'inline-flex min-h-[44px] items-center gap-1.5 rounded-xl px-4 py-2 text-xs font-semibold transition',
                                mod.status === 'berjalan'
                                    ? 'sehati-btn-primary text-sm'
                                    : 'border border-status-done-border bg-card text-status-done-text hover:bg-status-done-bg',
                            ]"
                            :data-test="`module-open-${mod.number}`"
                        >
                            <span>
                                {{
                                    mod.status === 'selesai'
                                        ? 'Baca Lagi'
                                        : 'Buka'
                                }}
                            </span>
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>

                        <button
                            v-else
                            type="button"
                            @click="toggleLockedModule(mod.number)"
                            :aria-expanded="expandedLockedModule === mod.number"
                            :aria-controls="`module-locked-${mod.number}`"
                            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-1.5 rounded-xl border border-status-locked-border bg-card px-3.5 py-2 text-xs font-semibold text-status-locked-text transition hover:bg-secondary"
                        >
                            <Lock class="size-4" aria-hidden="true" />
                            <span>Terkunci</span>
                        </button>
                    </div>
                </div>

                <p
                    v-if="
                        mod.status === 'terkunci' &&
                        expandedLockedModule === mod.number &&
                        mod.lockedReason
                    "
                    :id="`module-locked-${mod.number}`"
                    role="status"
                    aria-live="polite"
                    class="mt-3 rounded-xl border border-status-locked-border bg-card px-3.5 py-2.5 text-xs text-text-secondary"
                >
                    {{ mod.lockedReason }}
                </p>
            </article>
        </section>
    </div>
</template>
