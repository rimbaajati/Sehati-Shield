<script setup lang="ts">
import { Link, type InertiaLinkProps } from '@inertiajs/vue3';
import { ArrowRight, BookOpen, RotateCcw, Star } from '@lucide/vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

withDefaults(
    defineProps<{
        open: boolean;
        passed?: boolean;
        badgeLabel?: string;
        title: string;
        subtitle: string;
        stars: number;
        isNewRecord?: boolean;
        metrics: { label: string; value: string }[];
        primaryLabel: string;
        primaryHref: InertiaLinkProps['href'];
        fixLabel?: string;
        playAgainLabel?: string;
        reviewLabel?: string;
        saving?: boolean;
    }>(),
    {
        passed: true,
        badgeLabel: 'STAGE CLEAR!',
        isNewRecord: false,
        fixLabel: 'Perbaiki Jawaban',
        playAgainLabel: 'Main Lagi',
        reviewLabel: 'Lihat Pembahasan',
        saving: false,
    },
);

const emit = defineEmits<{
    'update:open': [value: boolean];
    playAgain: [];
    review: [];
}>();

const closeForReview = () => {
    emit('review');
    emit('update:open', false);
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent
            :show-close-button="false"
            class="overflow-hidden rounded-3xl border-[3px] border-cartoon-outline bg-[#fff9ec] p-0 shadow-[0_8px_0_var(--color-cartoon-outline)] sm:max-w-md"
            data-test="game-victory-dialog"
        >
            <!-- Banner Perayaan Atas -->
            <DialogHeader
                class="sehati-header-gradient relative overflow-hidden px-6 pt-6 pb-5 text-center"
            >
                <span
                    class="confetti-dot top-3 left-6 bg-[#fde047]"
                    aria-hidden="true"
                />
                <span
                    class="confetti-dot top-5 right-8 bg-[#2dd4bf]"
                    style="animation-delay: 0.15s"
                    aria-hidden="true"
                />
                <span
                    class="confetti-dot bottom-4 left-12 bg-[#ff4fa3]"
                    style="animation-delay: 0.3s"
                    aria-hidden="true"
                />
                <span
                    class="confetti-dot right-12 bottom-5 bg-[#4ade80]"
                    style="animation-delay: 0.2s"
                    aria-hidden="true"
                />

                <div
                    class="relative mx-auto flex size-16 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-[#fef3c7] shadow-[0_4px_0_var(--color-cartoon-outline)]"
                    aria-hidden="true"
                >
                    <CartoonIcon name="award" size-class="size-10" />
                </div>

                <div
                    class="mt-3 flex flex-wrap items-center justify-center gap-1.5"
                >
                    <span
                        class="rounded-full border-2 border-cartoon-outline bg-[#fff9ec] px-3 py-0.5 text-[11px] font-extrabold tracking-wide text-[#3f1d0d] uppercase shadow-[0_2px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        {{ badgeLabel }}
                    </span>
                    <span
                        v-if="isNewRecord"
                        class="rounded-full border-2 border-cartoon-outline bg-[#fde047] px-3 py-0.5 text-[11px] font-extrabold text-[#7c2d12] shadow-[0_2px_0_var(--color-cartoon-outline)] [text-shadow:none]"
                    >
                        ★ Rekor Baru!
                    </span>
                </div>

                <DialogTitle
                    class="mt-2 font-display text-2xl font-extrabold tracking-wide text-white"
                >
                    {{ title }}
                </DialogTitle>
                <DialogDescription
                    class="mt-1 text-xs leading-relaxed font-semibold text-white/95 sm:text-sm"
                >
                    {{ subtitle }}
                </DialogDescription>
            </DialogHeader>

            <!-- Bintang, Statistik, & Tombol Aksi -->
            <div class="space-y-4 px-5 py-5">
                <div
                    class="flex items-center justify-center gap-2"
                    aria-label="Rating bintang"
                >
                    <Star
                        v-for="n in 3"
                        :key="n"
                        :style="{ animationDelay: `${(n - 1) * 120}ms` }"
                        :class="[
                            'victory-star size-9 transition-transform',
                            n <= stars
                                ? 'fill-[#fbbf24] text-[#92400e] drop-shadow-[0_2px_0_rgba(63,29,13,0.45)]'
                                : 'fill-white text-[#b89f8d]',
                        ]"
                        aria-hidden="true"
                    />
                </div>

                <div
                    :class="[
                        'grid gap-2',
                        metrics.length === 2 ? 'grid-cols-2' : 'grid-cols-3',
                    ]"
                >
                    <div
                        v-for="metric in metrics"
                        :key="metric.label"
                        class="rounded-2xl border-2 border-cartoon-outline bg-white px-2.5 py-2.5 text-center shadow-[0_2px_0_var(--color-card-lip)]"
                    >
                        <p
                            class="text-[10px] font-extrabold tracking-wide text-[#6d4735] uppercase"
                        >
                            {{ metric.label }}
                        </p>
                        <p
                            class="mt-0.5 font-display text-base font-extrabold text-[#2d1409] sm:text-lg"
                        >
                            {{ metric.value }}
                        </p>
                    </div>
                </div>

                <p
                    v-if="saving"
                    class="text-center text-xs font-semibold text-[#6d4735]"
                >
                    Menyimpan capaian ke papan rekor...
                </p>

                <div class="space-y-2 pt-1">
                    <Link
                        v-if="passed"
                        :href="primaryHref"
                        class="sehati-btn-primary inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-2xl px-5 text-sm font-extrabold tracking-wide sm:text-base"
                        data-test="victory-primary-link"
                    >
                        <span>{{ primaryLabel }}</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </Link>
                    <button
                        v-else
                        type="button"
                        class="sehati-btn-primary inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-2xl px-5 text-sm font-extrabold tracking-wide sm:text-base"
                        data-test="victory-fix-btn"
                        @click="closeForReview"
                    >
                        <span>{{ fixLabel }}</span>
                        <ArrowRight class="size-4" aria-hidden="true" />
                    </button>

                    <div
                        :class="[
                            'grid gap-2',
                            passed ? 'grid-cols-2' : 'grid-cols-1',
                        ]"
                    >
                        <button
                            type="button"
                            class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-white px-3 text-xs font-extrabold text-[#2d1409] shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-secondary active:translate-y-0.5 sm:text-sm"
                            data-test="victory-play-again"
                            @click="emit('playAgain')"
                        >
                            <RotateCcw class="size-4" aria-hidden="true" />
                            <span>{{ playAgainLabel }}</span>
                        </button>
                        <button
                            v-if="passed"
                            type="button"
                            class="inline-flex min-h-[44px] items-center justify-center gap-1.5 rounded-xl border-2 border-cartoon-outline bg-[#fef3c7] px-3 text-xs font-extrabold text-[#7c2d12] shadow-[0_3px_0_var(--color-cartoon-outline)] transition hover:-translate-y-0.5 hover:bg-[#fde68a] active:translate-y-0.5 sm:text-sm"
                            data-test="victory-review-btn"
                            @click="closeForReview"
                        >
                            <BookOpen class="size-4" aria-hidden="true" />
                            <span>{{ reviewLabel }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </DialogContent>
    </Dialog>
</template>

<style scoped>
.victory-star {
    animation: victoryStarPop 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.confetti-dot {
    position: absolute;
    width: 10px;
    height: 10px;
    border-radius: 9999px;
    border: 1.5px solid #3f1d0d;
    opacity: 0.9;
    pointer-events: none;
    animation: confettiFloat 2.2s ease-in-out infinite alternate;
}

@keyframes victoryStarPop {
    0% {
        transform: scale(0.3) rotate(-18deg);
        opacity: 0;
    }
    70% {
        transform: scale(1.18) rotate(6deg);
        opacity: 1;
    }
    100% {
        transform: scale(1) rotate(0deg);
        opacity: 1;
    }
}

@keyframes confettiFloat {
    from {
        transform: translateY(0) rotate(0deg);
    }
    to {
        transform: translateY(-6px) rotate(18deg);
    }
}
</style>
