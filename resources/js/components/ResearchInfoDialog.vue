<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { Award, Building2, GraduationCap, UserRound } from '@lucide/vue';
import { computed, ref } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';

export type ResearchExaminer = {
    role: string;
    name: string;
};

export type ResearchAuthor = {
    name: string;
    nim: string;
};

type ResearchShared = {
    institution?: string;
    institutionLogoUrl?: string;
    researcher?: ResearchAuthor;
    examiners?: ResearchExaminer[];
};

const DEFAULT_INSTITUTION = 'Universitas Muhammadiyah PKU Surakarta';
const DEFAULT_INSTITUTION_LOGO_URL =
    '/storage/images/Logo%20Keperawatan%20UMPKU.png';
const DEFAULT_RESEARCHER: ResearchAuthor = {
    name: 'Nadia Anjilni Putri',
    nim: '1202306048',
};
const DEFAULT_EXAMINERS: ResearchExaminer[] = [
    { role: 'Penguji 1', name: 'Ns. Nurul Istiqomah, S.Kep., M.Kep' },
    { role: 'Penguji 2', name: 'Ns. Heni Purwaningsih, S.Kep., M.Kep' },
    { role: 'Penguji 3', name: 'Dr. Ns. Sri Mintarsih, M.Kes' },
];

withDefaults(
    defineProps<{
        buttonLabel?: string;
        triggerClass?: string;
    }>(),
    {
        buttonLabel: 'Tentang & Tim Penelitian',
        triggerClass:
            'inline-flex min-h-[44px] items-center gap-1.5 font-medium text-primary transition hover:opacity-80',
    },
);

const page = usePage();
const open = ref(false);

const research = computed<ResearchShared | undefined>(
    () =>
        (page.props as { research?: ResearchShared } | undefined)?.research ??
        undefined,
);

const institution = computed(
    () => research.value?.institution || DEFAULT_INSTITUTION,
);

const institutionLogoUrl = computed(
    () => research.value?.institutionLogoUrl || DEFAULT_INSTITUTION_LOGO_URL,
);

const researcher = computed(() =>
    research.value?.researcher?.name
        ? research.value.researcher
        : DEFAULT_RESEARCHER,
);

const examiners = computed(() =>
    research.value?.examiners && research.value.examiners.length > 0
        ? research.value.examiners
        : DEFAULT_EXAMINERS,
);
</script>

<template>
    <div class="inline-flex">
        <button
            type="button"
            :class="triggerClass"
            data-test="research-info-trigger"
            @click="open = true"
        >
            <GraduationCap class="size-4 shrink-0" aria-hidden="true" />
            <span>{{ buttonLabel }}</span>
        </button>

        <Dialog v-model:open="open">
            <DialogContent
                class="overflow-hidden rounded-3xl border-[3px] border-cartoon-outline bg-[#fff9ec] p-0 shadow-[0_8px_0_var(--color-cartoon-outline)] sm:max-w-lg"
                data-test="research-info-dialog"
            >
                <DialogHeader
                    class="sehati-header-gradient border-b-2 border-cartoon-outline px-6 py-5 text-left"
                >
                    <div class="flex items-center gap-3.5">
                        <span
                            class="flex size-12 shrink-0 items-center justify-center rounded-2xl border-2 border-cartoon-outline bg-card p-1.5 shadow-[0_3px_0_var(--color-cartoon-outline)]"
                            aria-hidden="true"
                        >
                            <AppLogo
                                variant="mark"
                                class="size-full object-contain"
                                alt=""
                            />
                        </span>
                        <div class="min-w-0 space-y-0.5">
                            <span
                                class="inline-flex items-center rounded-full border border-cartoon-outline bg-[#fff9ec] px-2.5 py-0.5 text-[10px] font-extrabold tracking-wide text-[#3f1d0d] uppercase [text-shadow:none]"
                            >
                                Identitas Penelitian
                            </span>
                            <DialogTitle
                                class="font-display text-lg font-extrabold text-brand-on-gradient sm:text-xl"
                            >
                                Tentang Aplikasi SEHATI
                            </DialogTitle>
                            <DialogDescription
                                class="text-xs font-medium text-brand-on-gradient/95"
                            >
                                Game Edukasi Pencegahan Kanker Serviks pada
                                Remaja
                            </DialogDescription>
                        </div>
                    </div>
                </DialogHeader>

                <div class="space-y-3.5 p-5 sm:p-6">
                    <div
                        class="flex items-start gap-3 rounded-2xl border-2 border-cartoon-outline bg-status-done-bg p-3.5 shadow-[0_3px_0_var(--color-cartoon-outline)]"
                    >
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card"
                            aria-hidden="true"
                        >
                            <UserRound class="size-5 text-status-done-text" />
                        </span>
                        <div class="min-w-0 space-y-0.5">
                            <p
                                class="text-[11px] font-extrabold tracking-wide text-status-done-text uppercase"
                            >
                                Peneliti
                            </p>
                            <p
                                class="font-display text-sm font-extrabold text-foreground sm:text-base"
                                data-test="research-author"
                            >
                                {{ researcher.name }}
                            </p>
                            <p
                                v-if="researcher.nim"
                                class="font-mono text-xs font-semibold text-text-secondary"
                            >
                                NIM {{ researcher.nim }}
                            </p>
                        </div>
                    </div>

                    <div
                        class="flex flex-col gap-2.5 rounded-2xl border-2 border-cartoon-outline bg-status-active-bg p-3.5 shadow-[0_3px_0_var(--color-cartoon-outline)] sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex items-start gap-3">
                            <span
                                class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card"
                                aria-hidden="true"
                            >
                                <Building2
                                    class="size-5 text-status-active-text"
                                />
                            </span>
                            <div class="min-w-0 space-y-0.5">
                                <p
                                    class="text-[11px] font-extrabold tracking-wide text-status-active-text uppercase"
                                >
                                    Instansi
                                </p>
                                <p
                                    class="font-display text-sm font-extrabold text-foreground sm:text-base"
                                    data-test="research-institution"
                                >
                                    {{ institution }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="w-fit shrink-0 rounded-xl border-2 border-cartoon-outline bg-white px-2.5 py-1 shadow-[0_2px_0_var(--color-cartoon-outline)]"
                        >
                            <img
                                :src="institutionLogoUrl"
                                alt="Logo Prodi Keperawatan UMPKU"
                                class="h-9 w-auto object-contain"
                                data-test="research-institution-logo"
                            />
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <h3
                            class="flex items-center gap-1.5 text-xs font-extrabold tracking-wide text-foreground uppercase sm:text-sm"
                        >
                            <Award
                                class="size-4 text-primary"
                                aria-hidden="true"
                            />
                            <span>Tim Penguji</span>
                        </h3>
                        <ul class="space-y-2" data-test="research-examiners">
                            <li
                                v-for="examiner in examiners"
                                :key="examiner.role"
                                class="flex flex-col gap-0.5 rounded-2xl border-2 border-cartoon-outline/25 bg-card p-3 sm:flex-row sm:items-center sm:justify-between sm:gap-3"
                            >
                                <span
                                    class="inline-flex w-fit shrink-0 rounded-full border border-cartoon-outline bg-warning-bg px-2.5 py-0.5 text-[11px] font-extrabold text-warning-text"
                                >
                                    {{ examiner.role }}
                                </span>
                                <span
                                    class="text-sm font-bold text-foreground sm:text-right"
                                >
                                    {{ examiner.name }}
                                </span>
                            </li>
                        </ul>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button
                            type="button"
                            class="sehati-btn-primary min-h-[44px] rounded-xl px-5 text-xs font-extrabold"
                            data-test="research-info-close"
                            @click="open = false"
                        >
                            Tutup
                        </button>
                    </div>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>
