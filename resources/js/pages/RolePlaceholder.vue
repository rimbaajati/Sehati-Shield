<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { LogOut, Shield } from '@lucide/vue';
import { computed } from 'vue';
import { logout } from '@/routes';

defineProps<{
    role: string;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <Head title="Panel Guru & Admin" />

    <section class="sehati-card space-y-5 p-6">
        <div class="flex items-start gap-3">
            <Shield
                class="mt-0.5 size-6 shrink-0 text-primary"
                aria-hidden="true"
            />
            <div class="space-y-1">
                <p
                    class="text-xs font-semibold tracking-wide text-primary uppercase"
                >
                    Peran: {{ role }}
                </p>
                <h1 class="text-xl font-bold text-foreground">
                    Halo, {{ user?.name ?? 'Pengguna' }} ({{ user?.username }})
                </h1>
            </div>
        </div>

        <div
            class="rounded-xl border border-info-border bg-info-bg p-4 text-sm leading-relaxed text-info-text"
            data-test="role-placeholder-message"
        >
            Halaman guru/admin menyusul pada tahap berikutnya.
        </div>

        <div>
            <Link
                :href="logout()"
                method="post"
                as="button"
                @click="handleLogout"
                class="sehati-btn-primary inline-flex min-h-[44px] items-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold"
                data-test="role-logout-button"
            >
                <LogOut class="size-4" aria-hidden="true" />
                <span>Keluar</span>
            </Link>
        </div>
    </section>
</template>
