<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import CartoonIcon from '@/components/CartoonIcon.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import type { User } from '@/types/auth';

defineProps<{
    account: {
        id: number;
        username: string;
        name: string;
        role: string;
        created_at: string | null;
        last_audit: string | null;
    };
    stats: { aktivitas: number };
}>();

const page = usePage();
const user = page.props.auth.user as User;

const passwordInput = useTemplateRef('passwordInput');

const flashStatus = (page.props.flash as { status?: string | null } | undefined)
    ?.status;
</script>

<template>
    <Head title="Profil Admin" />

    <div class="space-y-5">
        <header class="space-y-1">
            <h1 class="text-xl font-bold text-foreground">Profil Admin</h1>
            <p class="text-sm text-muted-foreground">
                Kelola nama tampilan akun admin. Username dan peran tidak dapat
                diubah dari panel.
            </p>
        </header>

        <div
            v-if="flashStatus"
            role="status"
            class="rounded-xl border border-status-done-border bg-status-done-bg px-4 py-3 text-sm font-medium text-status-done-text"
            data-test="admin-profile-flash"
        >
            {{ flashStatus }}
        </div>

        <section class="sehati-card space-y-4 p-5">
            <div class="flex items-start gap-3">
                <CartoonIcon name="user" size-class="size-6" />
                <div>
                    <h2 class="text-sm font-bold text-foreground">
                        Identitas Akun
                    </h2>
                    <p class="text-xs text-muted-foreground">
                        Data ini hanya dipakai untuk masuk ke panel admin.
                    </p>
                </div>
            </div>

            <dl
                class="grid gap-3 rounded-xl border border-border bg-secondary/60 p-4 text-sm sm:grid-cols-2"
            >
                <div>
                    <dt class="text-xs text-muted-foreground">Username</dt>
                    <dd
                        class="mt-0.5 font-mono font-semibold"
                        data-test="admin-profile-username"
                    >
                        {{ account.username }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Peran</dt>
                    <dd class="mt-0.5">
                        <StatusBadge tone="info" :label="account.role" />
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Nama tampilan</dt>
                    <dd class="mt-0.5 font-semibold">{{ account.name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">Terdaftar</dt>
                    <dd class="mt-0.5 font-semibold">
                        {{ account.created_at ?? '—' }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">
                        Aktivitas tercatat
                    </dt>
                    <dd
                        class="mt-0.5 font-semibold"
                        data-test="admin-profile-activity"
                    >
                        {{ stats.aktivitas }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-muted-foreground">
                        Aktivitas terakhir
                    </dt>
                    <dd class="mt-0.5 font-semibold">
                        {{ account.last_audit ?? '—' }}
                    </dd>
                </div>
            </dl>

            <Form
                :action="'/admin/profil'"
                method="patch"
                class="space-y-4"
                v-slot="{ errors, processing }"
            >
                <div class="grid max-w-md gap-2">
                    <Label for="admin-name">Nama Tampilan</Label>
                    <Input
                        id="admin-name"
                        name="name"
                        type="text"
                        required
                        maxlength="24"
                        :default-value="user?.name ?? ''"
                        autocomplete="nickname"
                        placeholder="Nama tampilan"
                        data-test="admin-profile-name-input"
                    />
                    <p class="text-xs text-muted-foreground">
                        Username ({{ account.username }}) tidak berubah saat
                        nama tampilan diperbarui.
                    </p>
                    <InputError :message="errors.name" />
                </div>

                <Button
                    type="submit"
                    class="sehati-btn-primary rounded-xl px-5 text-sm font-semibold"
                    :disabled="processing"
                    data-test="admin-profile-save"
                >
                    <Spinner v-if="processing" />
                    <span>Simpan Perubahan</span>
                </Button>
            </Form>
        </section>

        <section class="sehati-card space-y-4 p-5">
            <div class="space-y-1">
                <h2 class="text-sm font-bold text-foreground">
                    Hapus Akun Admin
                </h2>
                <p class="text-xs text-muted-foreground">
                    Menghapus akun admin tidak menghapus data peserta. Jejak
                    audit tetap tersimpan dengan nama pengguna sebagai arsip.
                </p>
            </div>

            <div
                class="rounded-xl border border-danger-border bg-danger-bg p-4"
            >
                <p class="text-xs leading-relaxed text-danger-text">
                    Tindakan ini tidak dapat dibatalkan. Pastikan sudah ada akun
                    admin lain yang dapat mengelola panel sebelum melanjutkan.
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button
                        variant="destructive"
                        class="min-h-[44px] rounded-xl font-semibold"
                    >
                        Hapus Akun Admin
                    </Button>
                </DialogTrigger>

                <DialogContent>
                    <Form
                        action="/admin/profil"
                        method="delete"
                        reset-on-success
                        :options="{ preserveScroll: true }"
                        @error="() => passwordInput?.focus()"
                        class="space-y-5"
                        v-slot="{ errors, processing, reset, clearErrors }"
                    >
                        <DialogHeader class="space-y-2">
                            <DialogTitle
                                >Yakin ingin menghapus akun admin?</DialogTitle
                            >
                            <DialogDescription>
                                Masukkan kata sandi untuk mengonfirmasi. Seluruh
                                sesi akan diakhiri setelah akun dihapus.
                            </DialogDescription>
                        </DialogHeader>

                        <div class="grid gap-2">
                            <Label for="delete_admin_password"
                                >Kata Sandi</Label
                            >
                            <PasswordInput
                                id="delete_admin_password"
                                name="password"
                                ref="passwordInput"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <DialogFooter class="gap-2">
                            <DialogClose as-child>
                                <Button
                                    type="button"
                                    variant="secondary"
                                    class="min-h-[44px] rounded-xl"
                                    @click="
                                        () => {
                                            clearErrors();
                                            reset();
                                        }
                                    "
                                >
                                    Batal
                                </Button>
                            </DialogClose>

                            <Button
                                type="submit"
                                variant="destructive"
                                class="min-h-[44px] rounded-xl font-semibold"
                                :disabled="processing"
                            >
                                Ya, Hapus Akun
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </section>

        <p class="text-xs text-muted-foreground">
            <Link
                href="/admin"
                class="font-semibold text-primary underline underline-offset-4"
            >
                ← Kembali ke Dasbor
            </Link>
        </p>
    </div>
</template>
