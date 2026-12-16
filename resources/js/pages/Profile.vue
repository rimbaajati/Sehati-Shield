<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, CheckCircle2, UserCircle2 } from '@lucide/vue';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/ProfileController';
import DeleteUser from '@/components/DeleteUser.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { beranda } from '@/routes';

defineProps<{
    className: string | null;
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

        <section class="sehati-card p-5 sm:p-6">
            <DeleteUser />
        </section>
    </div>
</template>
