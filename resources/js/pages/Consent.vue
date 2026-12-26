<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { CheckCircle2, LogOut, ShieldCheck, Sparkles } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import AppLogo from '@/components/AppLogo.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { beranda, logout } from '@/routes';
import { store } from '@/routes/consent';
import { show as showPrivacy } from '@/routes/privacy';

const props = defineProps<{
    textVersion: string;
    hasConsent: boolean;
    latestConsent: {
        text_version: string;
        parental_consent_status: string;
        consented_at: string | null;
    } | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const justRegistered = computed(() =>
    Boolean(page.props.flash?.just_registered),
);

const form = useForm({
    agreed: false,
    hpv_vaccination_history:
        user.value?.hpv_vaccination_history ??
        ('belum_pernah' as 'pernah' | 'belum_pernah'),
});

const submit = () => {
    form.post(store.url());
};

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <Head title="Persetujuan Penggunaan Data" />

    <div class="min-h-dvh bg-background px-4 py-6 text-foreground sm:px-6">
        <div class="mx-auto w-full max-w-lg space-y-5">
            <header
                class="sehati-header-gradient rounded-[var(--radius-card)] p-5 shadow-[var(--shadow-card)]"
            >
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl border-2 border-cartoon-outline bg-card p-1 shadow-[0_2px_0_var(--color-card-lip)]"
                            aria-hidden="true"
                        >
                            <AppLogo
                                variant="mark"
                                class="size-full object-contain"
                                alt=""
                            />
                        </span>
                        <div>
                            <p
                                class="text-xs font-medium text-brand-on-gradient/90"
                            >
                                SEHATI - Langkah Awal
                            </p>
                            <h1 class="mt-0.5 text-xl font-bold tracking-tight">
                                Persetujuan Penggunaan Data
                            </h1>
                        </div>
                    </div>

                    <Link
                        :href="logout()"
                        method="post"
                        as="button"
                        @click="handleLogout"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-brand-on-gradient/35 bg-brand-on-gradient/15 px-3 text-sm font-medium text-brand-on-gradient transition hover:bg-brand-on-gradient/25"
                        data-test="consent-logout-button"
                    >
                        <LogOut class="size-4" aria-hidden="true" />
                        <span>Keluar</span>
                    </Link>
                </div>
            </header>

            <section
                v-if="user"
                aria-label="Informasi username akunmu"
                class="sehati-card border-status-active-border bg-status-active-bg p-5"
            >
                <div class="flex items-start gap-3">
                    <Sparkles
                        class="mt-0.5 size-5 shrink-0 text-status-active-text"
                        aria-hidden="true"
                    />
                    <div class="space-y-1.5">
                        <p
                            v-if="justRegistered"
                            class="text-sm font-semibold text-status-active-text"
                        >
                            Akun berhasil dibuat! Catat username kamu agar tidak
                            lupa:
                        </p>
                        <p
                            v-else
                            class="text-sm font-semibold text-status-active-text"
                        >
                            Halo, {{ user.name }}! Ini username akunmu:
                        </p>
                        <p
                            class="inline-block rounded-xl border border-status-active-border bg-card px-4 py-2 text-lg font-bold tracking-wide text-foreground"
                            data-test="generated-username"
                        >
                            {{ user.username }}
                        </p>
                        <p class="text-xs text-text-secondary">
                            Kamu akan memakai username ini setiap kali masuk ke
                            SEHATI.
                        </p>
                    </div>
                </div>
            </section>

            <main class="sehati-card space-y-5 p-5 sm:p-6">
                <div
                    role="note"
                    class="rounded-xl border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
                >
                    <p class="font-semibold">
                        [PLACEHOLDER: mekanisme persetujuan orang tua/wali belum
                        diputuskan]
                    </p>
                    <p class="mt-1 text-xs leading-relaxed">
                        Teks persetujuan di bawah ini masih bersifat sementara
                        sambil menunggu peninjauan dan penetapan mekanisme
                        persetujuan orang tua/wali untuk peserta di bawah 18
                        tahun (versi: {{ textVersion }}).
                    </p>
                </div>

                <div
                    class="space-y-3 text-sm leading-relaxed text-text-secondary"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2.5"
                    >
                        <h2 class="text-base font-semibold text-foreground">
                            Ringkasan Cara SEHATI Menjaga Datamu
                        </h2>
                        <span
                            class="inline-flex items-center rounded-xl border border-border bg-white px-2.5 py-1 shadow-xs"
                        >
                            <img
                                src="/storage/images/Logo%20Keperawatan%20UMPKU.png"
                                alt="Logo Prodi Keperawatan UMPKU"
                                class="h-7 w-auto object-contain"
                            />
                        </span>
                    </div>
                    <ul class="list-disc space-y-2 pl-5">
                        <li>
                            <strong>Penyelenggara penelitian:</strong>
                            dikembangkan oleh
                            <strong>Nadia Anjilni Putri</strong>
                            (NIM 1202306048) dalam penelitian edukasi kesehatan
                            <strong
                                >Universitas Muhammadiyah PKU Surakarta</strong
                            >.
                        </li>
                        <li>
                            <strong>Tujuan data:</strong> digunakan untuk
                            menyimpan progres belajarmu (pretest, 6 modul, TTS,
                            dan posttest) serta membantu evaluasi pembelajaran.
                        </li>
                        <li>
                            <strong>Data yang dikumpulkan:</strong> nama
                            panggilan, username acak, kode kelas (jika diisi),
                            jawaban asesmen/kuis/TTS, serta catatan persetujuan
                            ini. Tidak ada nama asli, email, alamat, kontak,
                            atau lokasi.
                        </li>
                        <li>
                            <strong>Siapa yang dapat melihat:</strong> progres
                            pribadimu hanya untuk dirimu sendiri. Guru atau
                            admin hanya melihat rekap agregat kelas tanpa nama
                            asli.
                        </li>
                        <li>
                            <strong>Hak menghapus data:</strong> kamu dapat
                            menghapus akun beserta seluruh data belajarmu kapan
                            saja melalui halaman Profil.
                        </li>
                    </ul>
                </div>

                <div
                    class="flex items-center justify-between rounded-xl border border-border bg-secondary p-3.5 text-sm"
                >
                    <span class="text-secondary-foreground"
                        >Ingin membaca penjelasan lengkap?</span
                    >
                    <Link
                        :href="showPrivacy()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 px-2 font-semibold text-primary transition hover:opacity-80"
                    >
                        <ShieldCheck class="size-4" aria-hidden="true" />
                        <span>Kebijakan Privasi</span>
                    </Link>
                </div>

                <div
                    v-if="hasConsent && latestConsent"
                    class="rounded-xl border border-status-done-border bg-status-done-bg p-4 text-sm text-status-done-text"
                >
                    <div class="flex items-center gap-2 font-semibold">
                        <CheckCircle2 class="size-4" aria-hidden="true" />
                        <span>Persetujuan kamu sudah tercatat.</span>
                    </div>
                    <p class="mt-1 text-xs">
                        Versi teks: {{ latestConsent.text_version }} · Status
                        orang tua/wali:
                        {{ latestConsent.parental_consent_status }}
                    </p>
                    <Link
                        :href="beranda()"
                        class="sehati-btn-primary mt-4 inline-flex w-full items-center justify-center rounded-xl px-4 py-3 text-sm font-semibold"
                    >
                        Lanjut ke Beranda
                    </Link>
                </div>

                <form v-else @submit.prevent="submit" class="space-y-4">
                    <fieldset
                        class="space-y-2 rounded-xl border border-border bg-card p-3.5"
                    >
                        <legend
                            class="px-1 text-sm font-semibold text-foreground"
                        >
                            Riwayat Vaksinasi HPV (Karakteristik Responden)
                        </legend>
                        <p class="text-xs text-muted-foreground">
                            Apakah kamu pernah mendapatkan vaksinasi HPV
                            sebelumnya?
                        </p>
                        <div class="grid gap-2 pt-1 sm:grid-cols-2">
                            <label
                                class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-xl border border-border bg-secondary/60 px-3 py-2 text-sm font-medium text-foreground transition hover:bg-secondary"
                            >
                                <input
                                    v-model="form.hpv_vaccination_history"
                                    type="radio"
                                    name="hpv_vaccination_history"
                                    value="pernah"
                                    class="size-4 accent-primary"
                                    data-test="hpv-history-pernah"
                                />
                                <span>Pernah</span>
                            </label>
                            <label
                                class="flex min-h-[44px] cursor-pointer items-center gap-2.5 rounded-xl border border-border bg-secondary/60 px-3 py-2 text-sm font-medium text-foreground transition hover:bg-secondary"
                            >
                                <input
                                    v-model="form.hpv_vaccination_history"
                                    type="radio"
                                    name="hpv_vaccination_history"
                                    value="belum_pernah"
                                    class="size-4 accent-primary"
                                    data-test="hpv-history-belum"
                                />
                                <span>Belum pernah</span>
                            </label>
                        </div>
                        <InputError
                            :message="form.errors.hpv_vaccination_history"
                        />
                    </fieldset>

                    <div class="rounded-xl border border-border bg-card p-3.5">
                        <Label
                            for="agreed"
                            class="flex min-h-[44px] items-start gap-3 text-sm leading-snug text-foreground"
                        >
                            <Checkbox
                                id="agreed"
                                v-model="form.agreed"
                                class="mt-0.5"
                                aria-describedby="agreed-help"
                            />
                            <span id="agreed-help">
                                Saya telah membaca penjelasan di atas dan setuju
                                untuk melanjutkan penggunaan aplikasi SEHATI
                                (termasuk catatan bahwa mekanisme persetujuan
                                orang tua/wali masih berstatus placeholder).
                            </span>
                        </Label>
                        <InputError
                            class="mt-2"
                            :message="form.errors.agreed"
                        />
                    </div>

                    <Button
                        type="submit"
                        class="sehati-btn-primary w-full rounded-xl text-sm font-semibold"
                        :disabled="form.processing"
                        data-test="agree-consent-button"
                    >
                        <Spinner v-if="form.processing" />
                        <span>Setuju dan Lanjutkan ke Beranda</span>
                    </Button>
                </form>
            </main>
        </div>
    </div>
</template>
