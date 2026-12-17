<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogo from '@/components/AppLogo.vue';
import { home } from '@/routes';
import { show as showPrivacy } from '@/routes/privacy';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="sehati-auth-shell relative isolate flex min-h-dvh items-center justify-center overflow-hidden px-4 py-8 sm:px-6"
    >
        <!-- Gambar ilustrasi lokal dari folder storage menjadi latar belakang penuh halaman. -->
        <div class="absolute inset-0 z-0 bg-[#2e1042]" aria-hidden="true" />
        <div
            class="absolute inset-0 z-0 bg-cover bg-center"
            style="background-image: url('/storage/images/sehati-klinik.jpg')"
            aria-hidden="true"
        />
        <div
            class="absolute inset-0 z-0 bg-[linear-gradient(135deg,rgba(46,16,66,0.56),rgba(88,28,135,0.42))]"
            aria-hidden="true"
        />

        <div class="relative z-10 w-full max-w-[400px]">
            <main
                class="sehati-auth-card rounded-2xl border-[3px] border-[#111111] bg-white px-6 py-7 shadow-[0_8px_0_rgba(17,17,17,0.35),0_22px_48px_rgba(24,8,40,0.48)] sm:px-8 sm:py-8"
                data-test="auth-card"
            >
                <header class="text-center">
                    <h1
                        class="font-display text-lg font-extrabold tracking-wide text-slate-900 uppercase sm:text-xl"
                    >
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="mt-1 text-xs font-medium tracking-wide text-slate-500 sm:text-sm"
                    >
                        {{ description }}
                    </p>

                    <div class="my-5 flex justify-center">
                        <Link
                            :href="home()"
                            class="group flex size-32 items-center justify-center rounded-full border-[4px] border-[#111111] bg-[radial-gradient(circle_at_50%_40%,#faf5ff_0%,#c084fc_50%,#581c87_100%)] p-3.5 shadow-[0_5px_0_#111111,0_10px_22px_rgba(59,18,84,0.3)] transition-transform duration-150 hover:-translate-y-0.5 sm:size-36"
                            data-test="auth-logo-link"
                            aria-label="Kembali ke beranda SEHATI"
                        >
                            <AppLogo
                                variant="mark"
                                class="sehati-logo-cartoon-outline size-full object-contain"
                                alt="Logo SEHATI"
                            />
                        </Link>
                    </div>
                </header>

                <slot />
            </main>

            <footer
                class="mt-4 text-center text-xs text-white drop-shadow-[0_1.5px_2px_rgba(17,17,17,0.85)]"
            >
                <Link
                    :href="showPrivacy()"
                    class="inline-flex min-h-[44px] items-center px-3 font-semibold transition hover:opacity-85"
                >
                    Kebijakan Privasi SEHATI
                </Link>
            </footer>
        </div>
    </div>
</template>
