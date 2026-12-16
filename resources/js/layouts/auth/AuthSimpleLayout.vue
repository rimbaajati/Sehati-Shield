<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';
import { show as showPrivacy } from '@/routes/privacy';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="flex min-h-dvh flex-col items-center justify-center bg-background px-4 py-6 sm:px-6"
    >
        <div class="w-full max-w-md space-y-5">
            <header
                class="sehati-header-gradient rounded-[var(--radius-card)] p-5 shadow-[var(--shadow-card)]"
            >
                <Link
                    :href="home()"
                    class="inline-flex min-h-[44px] items-center gap-2.5 text-lg font-semibold tracking-tight text-brand-on-gradient"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-xl border border-brand-on-gradient/30 bg-brand-on-gradient/15 text-base font-bold"
                        aria-hidden="true"
                    >
                        S
                    </span>
                    <span>SEHATI</span>
                </Link>
                <p class="mt-2 text-sm text-brand-on-gradient/95">
                    Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!
                </p>
            </header>

            <main class="sehati-card p-5 sm:p-6">
                <div class="mb-5 space-y-1.5">
                    <h1 class="text-xl font-semibold text-foreground">
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ description }}
                    </p>
                </div>

                <slot />
            </main>

            <footer class="text-center text-xs text-muted-foreground">
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center px-3 font-medium text-primary underline underline-offset-4"
                >
                    Kebijakan Privasi SEHATI
                </Link>
            </footer>
        </div>
    </div>
</template>
