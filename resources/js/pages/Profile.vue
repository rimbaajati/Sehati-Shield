<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, ShieldCheck, UserCircle2 } from '@lucide/vue';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import ResearchInfoDialog from '@/components/ResearchInfoDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { beranda } from '@/routes';
import { show as showPrivacy } from '@/routes/privacy';

defineProps<{
    className: string | null;
    canJoinClass?: boolean;
    latestConsent: {
        text_version: string;
        parental_consent_status: string;
        consented_at: string | null;
    } | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
const flashStatus = computed(() => page.props.flash?.status);
</script>

<template>
    <Head title="Profil Akun" />

    <div class="space-y-5">
        <div>
            <Link
                :href="beranda()"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-border bg-card px-3.5 text-sm font-medium text-foreground transition hover:bg-secondary"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                <span>Kembali ke Beranda</span>
            </Link>
        </div>

        <section class="sehati-card space-y-5 p-5 sm:p-6">
            <div class="flex items-start gap-3">
                <UserCircle2
                    class="mt-0.5 size-6 shrink-0 text-primary"
                    aria-hidden="true"
                />
                <div>
                    <h1 class="text-xl font-bold text-foreground">
                        Profil Akun
                    </h1>
                    <p class="text-sm text-muted-foreground">
                        Kelola nama panggilan dan pengaturan privasi akunmu.
                    </p>
                </div>
            </div>

            <div
                v-if="flashStatus"
                role="status"
                class="rounded-xl border border-status-done-border bg-status-done-bg p-3.5 text-sm font-medium text-status-done-text"
            >
                {{ flashStatus }}
            </div>

            <dl
                class="grid gap-3 rounded-xl border border-border bg-secondary/70 p-4 text-sm sm:grid-cols-2"
            >
                <div>
                    <dt class="text-xs text-muted-foreground">Username</dt>
                    <dd class="mt-0.5 font-semibold text-foreground">
                        {{ user?.username }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Peran</dt>
                    <dd class="mt-0.5 font-semibold text-foreground capitalize">
                        {{ user?.role }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Kelas</dt>
                    <dd class="mt-0.5 font-semibold text-foreground">
                        {{ className ?? 'Mandiri (tanpa kelas)' }}
                    </dd>
                </div>
                <div v-if="user?.hpv_vaccination_history">
                    <dt class="text-xs text-muted-foreground">
                        Riwayat Vaksinasi HPV
                    </dt>
                    <dd class="mt-0.5 font-semibold text-foreground">
                        {{
                            user.hpv_vaccination_history === 'pernah'
                                ? 'Pernah'
                                : 'Belum pernah'
                        }}
                    </dd>
                </div>
                <div v-if="latestConsent">
                    <dt class="text-xs text-muted-foreground">
                        Persetujuan Data
                    </dt>
                    <dd
                        class="mt-0.5 inline-flex items-center gap-1.5 font-semibold text-status-done-text"
                    >
                        <CheckCircle2 class="size-4" aria-hidden="true" />
                        <span>{{ latestConsent.text_version }}</span>
                    </dd>
                </div>
            </dl>

            <Form
                v-bind="ProfileController.update.form()"
                class="space-y-4"
                v-slot="{ errors, processing }"
            >
                <div class="grid gap-2">
                    <Label for="name">Nama Panggilan</Label>
                    <Input
                        id="name"
                        name="name"
                        type="text"
                        required
                        maxlength="24"
                        :default-value="user?.name ?? ''"
                        autocomplete="nickname"
                        placeholder="Nama panggilan"
                    />
                    <p class="text-xs text-muted-foreground">
                        Username ({{ user?.username }}) tidak berubah saat nama
                        panggilan diperbarui.
                    </p>
                    <InputError :message="errors.name" />
                </div>

                <fieldset class="grid gap-2">
                    <legend class="text-sm font-medium text-foreground">
                        Riwayat Vaksinasi HPV
                    </legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            class="flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl border border-border bg-secondary/60 px-3 py-2 text-sm font-medium text-foreground"
                        >
                            <input
                                type="radio"
                                name="hpv_vaccination_history"
                                value="pernah"
                                :checked="
                                    user?.hpv_vaccination_history === 'pernah'
                                "
                                class="size-4 accent-primary"
                            />
                            <span>Pernah</span>
                        </label>
                        <label
                            class="flex min-h-[44px] cursor-pointer items-center gap-2 rounded-xl border border-border bg-secondary/60 px-3 py-2 text-sm font-medium text-foreground"
                        >
                            <input
                                type="radio"
                                name="hpv_vaccination_history"
                                value="belum_pernah"
                                :checked="
                                    user?.hpv_vaccination_history !== 'pernah'
                                "
                                class="size-4 accent-primary"
                            />
                            <span>Belum pernah</span>
                        </label>
                    </div>
                    <InputError :message="errors.hpv_vaccination_history" />
                </fieldset>

                <div v-if="canJoinClass" class="grid gap-2">
                    <Label for="class_code">Kode Kelas (Opsional)</Label>
                    <Input
                        id="class_code"
                        name="class_code"
                        type="text"
                        maxlength="32"
                        class="uppercase"
                        placeholder="Contoh: KELAS7"
                        data-test="profile-class-code-input"
                    />
                    <p class="text-xs text-muted-foreground">
                        Untuk kelas 7–9: masukkan kode dari gurumu atau gunakan
                        KELAS7, KELAS8, atau KELAS9.
                    </p>
                    <InputError :message="errors.class_code" />
                </div>

                <Button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                    :disabled="processing"
                    data-test="update-profile-button"
                >
                    <Spinner v-if="processing" />
                    <span>Simpan Perubahan</span>
                </Button>
            </Form>
        </section>

        <section id="pengaturan" class="sehati-card space-y-5 p-5 sm:p-6">
            <div
                class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-border bg-secondary/70 p-4"
            >
                <div class="space-y-0.5">
                    <h2 class="text-sm font-bold text-foreground">
                        Pengaturan &amp; Privasi Akun
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Pelajari bagaimana SEHATI (Universitas Muhammadiyah PKU
                        Surakarta) menjaga kerahasiaan data peserta.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <ResearchInfoDialog
                        button-label="Tentang Penelitian"
                        trigger-class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-border bg-card px-3.5 text-xs font-bold text-foreground transition hover:bg-secondary"
                    />
                    <Link
                        :href="showPrivacy()"
                        class="inline-flex min-h-[44px] items-center gap-1.5 rounded-xl border border-border bg-card px-3.5 text-xs font-bold text-primary transition hover:bg-secondary"
                    >
                        <ShieldCheck class="size-4" aria-hidden="true" />
                        <span>Kebijakan Privasi</span>
                    </Link>
                </div>
            </div>

            <DeleteUser />
        </section>
    </div>
</template>
