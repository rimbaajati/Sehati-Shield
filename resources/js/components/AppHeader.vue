<script setup lang="ts">
import { Link, type InertiaLinkProps } from '@inertiajs/vue3';
import AppLogo from '@/components/AppLogo.vue';
import CartoonIcon, {
    type CartoonIconName,
} from '@/components/CartoonIcon.vue';

withDefaults(
    defineProps<{
        brandHref: InertiaLinkProps['href'];
        badgeText?: string | null;
        badgeIcon?: CartoonIconName;
        badgeMobileHidden?: boolean;
    }>(),
    {
        badgeText: null,
        badgeIcon: 'sparkles',
        badgeMobileHidden: false,
    },
);
</script>

<template>
    <header
        class="sehati-header-gradient relative overflow-hidden shadow-[0_4px_0_rgba(63,29,13,0.16)]"
    >
        <div
            class="pointer-events-none absolute -top-10 -left-10 size-36 rounded-full bg-white/15 blur-xl"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute -right-8 -bottom-10 size-40 rounded-full bg-[#ff4fa3]/30 blur-xl"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute top-2 right-1/3 size-3 rounded-full bg-white/25"
            aria-hidden="true"
        />
        <div
            class="pointer-events-none absolute bottom-2 left-1/3 size-2 rounded-full bg-white/20"
            aria-hidden="true"
        />

        <div
            class="relative mx-auto flex w-full max-w-5xl items-center justify-between gap-2 px-4 py-2.5 sm:px-6 sm:py-3"
        >
            <Link
                :href="brandHref"
                class="group inline-flex min-h-[44px] items-center gap-3 font-semibold text-brand-on-gradient"
            >
                <AppLogo
                    variant="mark"
                    class="sehati-logo-cartoon-outline-sm size-11 shrink-0 object-contain transition-transform duration-150 group-hover:scale-105 group-hover:-rotate-3 sm:size-12"
                    alt=""
                    aria-hidden="true"
                />
                <div class="flex items-center gap-2 leading-tight">
                    <span
                        class="block font-display text-lg font-extrabold tracking-wide sm:text-xl"
                    >
                        SEHATI
                    </span>
                    <span
                        v-if="badgeText"
                        :class="[
                            badgeMobileHidden
                                ? 'hidden sm:inline-flex'
                                : 'inline-flex',
                            'items-center gap-1 rounded-full border-[1.5px] border-cartoon-outline bg-[#fff9ec] px-2 py-0.5 text-[11px] font-extrabold text-[#3f1d0d] shadow-[0_2px_0_rgba(63,29,13,0.3)] [text-shadow:none]',
                        ]"
                    >
                        <CartoonIcon :name="badgeIcon" size-class="size-3.5" />
                        <span>{{ badgeText }}</span>
                    </span>
                </div>
            </Link>

            <nav aria-label="Navigasi akun" class="flex items-center gap-2">
                <slot name="actions" />
            </nav>
        </div>
    </header>
</template>
