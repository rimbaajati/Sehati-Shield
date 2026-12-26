<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import { beranda, home } from '@/routes';
import { show as showConsent } from '@/routes/consent';

const page = usePage();
const user = computed(() => page.props.auth.user);

const backHref = computed(() => {
    if (!user.value) {
        return home();
    }

    return user.value.has_consent === false ? showConsent() : beranda();
});

const backLabel = computed(() => {
    if (!user.value) {
        return 'Kembali ke Halaman Awal';
    }

    return user.value.has_consent === false
        ? 'Kembali ke Persetujuan'
        : 'Kembali ke Beranda';
});
</script>

<template>
    <Head title="Kebijakan Privasi" />

    <div class="min-h-dvh bg-background px-4 py-6 text-foreground sm:px-6">
        <div class="mx-auto w-full max-w-2xl space-y-5">
            <header
                class="sehati-header-gradient rounded-[var(--radius-card)] p-5 shadow-[var(--shadow-card)]"
            >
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
                            SEHATI - Perlindungan Data Remaja
                        </p>
                        <h1 class="text-xl font-bold tracking-tight">
                            Kebijakan Privasi
                        </h1>
                    </div>
                </div>
            </header>

            <main class="sehati-card space-y-5 p-5 sm:p-6">
                <div
                    class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-secondary/60 px-4 py-2.5"
                >
                    <div class="text-xs leading-relaxed text-text-secondary">
                        <p class="font-bold text-foreground">
                            Universitas Muhammadiyah PKU Surakarta
                        </p>
                        <p>Peneliti: Nadia Anjilni Putri (NIM 1202306048)</p>
                    </div>
                    <img
                        src="/storage/images/Logo%20Keperawatan%20UMPKU.png"
                        alt="Logo Prodi Keperawatan UMPKU"
                        class="sehati-logo-white-outline h-12 w-auto shrink-0 object-contain sm:h-14"
                    />
                </div>

                <div
                    role="note"
                    class="rounded-xl border border-warning-border bg-warning-bg p-4 text-sm text-warning-text"
                >
                    <p class="font-semibold">
                        [BELUM FINAL: Kebijakan Privasi Placeholder]
                    </p>
                    <p class="mt-1 text-xs leading-relaxed">
                        Dokumen ini disiapkan oleh peneliti
                        <strong>Nadia Anjilni Putri (NIM 1202306048)</strong>
                        untuk kegiatan edukasi dan penelitian kesehatan
                        <strong>Universitas Muhammadiyah PKU Surakarta</strong>
                        dengan bahasa yang mudah dipahami remaja.
                    </p>
                </div>

                <section
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2 class="text-base font-semibold text-foreground">
                        1. Data apa yang kami simpan?
                    </h2>
                    <p>
                        SEHATI hanya menyimpan data yang benar-benar diperlukan
                        untuk belajarmu:
                    </p>
                    <ul class="list-disc space-y-1 pl-5">
                        <li>
                            Nama panggilan dan username acak (misalnya
                            Nadia048).
                        </li>
                        <li>
                            Kode kelas opsional jika kamu bergabung dengan
                            kelas.
                        </li>
                        <li>
                            Catatan persetujuan (versi teks, status, dan waktu).
                        </li>
                        <li>
                            Jawaban serta skor pretest, modul, kuis, TTS, dan
                            posttest.
                        </li>
                    </ul>
                </section>

                <section
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2 class="text-base font-semibold text-foreground">
                        2. Data apa yang TIDAK kami minta?
                    </h2>
                    <p>
                        Kami tidak meminta nama lengkap asli, alamat rumah,
                        nomor telepon, email, atau lokasi GPS. Kami juga tidak
                        memasang pelacak iklan atau analitik pihak ketiga.
                    </p>
                </section>

                <section
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2 class="text-base font-semibold text-foreground">
                        3. Siapa yang bisa melihat datamu?
                    </h2>
                    <p>
                        Hanya kamu yang dapat melihat rincian jawaban dan
                        progres akunmu. Guru hanya dapat melihat rekap agregat
                        kelas (misalnya jumlah peserta selesai dan rata-rata
                        kelas) tanpa data pribadi per individu.
                    </p>
                </section>

                <section
                    class="space-y-2 text-sm leading-relaxed text-text-secondary"
                >
                    <h2 class="text-base font-semibold text-foreground">
                        4. Hak untuk menghapus akun dan data
                    </h2>
                    <p>
                        Kamu berhak menghapus akun dan seluruh data belajarmu
                        kapan saja melalui menu <strong>Profil</strong>. Saat
                        kamu mengonfirmasi penghapusan dengan kata sandi,
                        seluruh riwayat asesmen, progres modul, kuis, permainan,
                        dan persetujuan akan langsung dihapus dari basis data.
                    </p>
                </section>

                <div class="pt-2">
                    <Link
                        :href="backHref"
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-secondary px-4 py-2.5 text-sm font-semibold text-secondary-foreground transition hover:bg-muted"
                    >
                        <ArrowLeft class="size-4" aria-hidden="true" />
                        <span>{{ backLabel }}</span>
                    </Link>
                </div>
            </main>
        </div>
    </div>
</template>
