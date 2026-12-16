<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { AlertCircle, ShieldCheck } from '@lucide/vue';
import { computed } from 'vue';
import JourneyCard from '@/components/JourneyCard.vue';
import ProgressBar from '@/components/ProgressBar.vue';
import { show as showPrivacy } from '@/routes/privacy';
import type { JourneyStatus } from '@/types/journey';

defineProps<{
    className: string | null;
    journeyStatus: JourneyStatus;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const journeyLockMessage = computed(() => page.props.flash?.journey_lock);
</script>

<template>
    <Head title="Beranda" />

    <div class="space-y-5">
        <div
            v-if="journeyLockMessage"
            role="alert"
            class="flex items-start gap-3 rounded-[var(--radius-card)] border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
            data-test="journey-lock-banner"
        >
            <AlertCircle class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
            <p class="leading-relaxed font-medium">{{ journeyLockMessage }}</p>
        </div>

        <section class="sehati-card space-y-4 p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="space-y-1">
                    <h1 class="text-2xl font-bold text-foreground">
                        Halo, {{ user?.name ?? 'Teman' }}!
                    </h1>
                    <p class="text-sm text-text-secondary">
                        Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!
                    </p>
                    <p class="text-xs text-text-muted">
                        Username:
                        <strong
                            class="font-semibold text-foreground"
                            data-test="beranda-username"
                        >
                            {{ user?.username }}
                        </strong>
                    </p>
                </div>

                <div
                    v-if="className"
                    class="rounded-xl border border-info-border bg-info-bg px-3.5 py-2 text-xs font-semibold text-info-text"
                >
                    Kelas: {{ className }}
                </div>
            </div>

            <ProgressBar
                :value="journeyStatus.progressPercent"
                label="Progres Perjalanan Belajarmu"
            />
        </section>

        <section aria-labelledby="journey-heading" class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2
                    id="journey-heading"
                    class="text-lg font-bold text-foreground"
                >
                    Perjalanan Belajarmu
                </h2>
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center gap-1.5 px-2 text-xs font-medium text-primary underline underline-offset-4"
                >
                    <ShieldCheck class="size-4" aria-hidden="true" />
                    <span>Privasi</span>
                </Link>
            </div>

            <div class="space-y-3">
                <JourneyCard
                    v-for="(step, index) in journeyStatus.steps"
                    :key="step.key"
                    :step="step"
                    :step-number="index + 1"
                />
            </div>
        </section>
    </div>
</template>
