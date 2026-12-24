<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Hash, Lock, User } from '@lucide/vue';
import AuthPillInput from '@/components/AuthPillInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Daftar Akun',
        description: '',
    },
});
</script>

<template>
    <Head title="Daftar Akun" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
    >
        <div class="grid gap-3">
            <AuthPillInput
                id="name"
                label="Nama Panggilan"
                type="text"
                name="name"
                required
                autofocus
                :tabindex="1"
                autocomplete="nickname"
                maxlength="24"
                placeholder="Nama Panggilan"
                help-id="name-help"
                help-text="Gunakan huruf dan angka saja (2–24 karakter). Tanpa email atau nomor HP."
                :error="errors.name"
            >
                <template #icon>
                    <User class="size-4" />
                </template>
            </AuthPillInput>

            <AuthPillInput
                id="class_code"
                label="Kode Kelas (Opsional)"
                type="text"
                name="class_code"
                :tabindex="2"
                maxlength="32"
                placeholder="Kode Kelas (mis. KELAS7 / KELAS8 / KELAS9)"
                help-id="class-code-help"
                help-text="Untuk kelas 7–9: isi kode dari guru atau pakai KELAS7, KELAS8, KELAS9 (kosongkan jika mandiri)."
                :error="errors.class_code"
            >
                <template #icon>
                    <Hash class="size-4" />
                </template>
            </AuthPillInput>

            <AuthPillInput
                id="password"
                label="Kata Sandi"
                name="password"
                required
                password-toggle
                :tabindex="3"
                autocomplete="new-password"
                placeholder="Kata Sandi (min. 8 karakter)"
                :passwordrules="passwordRules"
                :error="errors.password"
            >
                <template #icon>
                    <Lock class="size-4" />
                </template>
            </AuthPillInput>

            <AuthPillInput
                id="password_confirmation"
                label="Konfirmasi Kata Sandi"
                name="password_confirmation"
                required
                password-toggle
                :tabindex="4"
                autocomplete="new-password"
                placeholder="Ulangi Kata Sandi"
                :passwordrules="passwordRules"
                :error="errors.password_confirmation"
            >
                <template #icon>
                    <Lock class="size-4" />
                </template>
            </AuthPillInput>

            <Button
                type="submit"
                class="sehati-auth-pill-btn mx-auto mt-1 flex min-h-[44px] w-44 items-center justify-center gap-2 rounded-md border-2 border-[#111111] text-sm font-extrabold tracking-wider text-white uppercase shadow-[0_4px_0_#111111] transition-all hover:-translate-y-0.5 active:translate-y-[2px] active:shadow-[0_1px_0_#111111]"
                :tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                <span>DAFTAR</span>
            </Button>
        </div>

        <div class="text-center text-xs text-slate-500">
            Sudah punya akun?
            <TextLink
                :href="login()"
                :tabindex="6"
                class="font-bold text-[#c2410c] hover:text-[#ea580c]"
            >
                Masuk di sini
            </TextLink>
        </div>
    </Form>
</template>
