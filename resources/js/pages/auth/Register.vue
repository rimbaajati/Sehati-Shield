<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Daftar Akun SEHATI',
        description:
            'Cukup pakai nama panggilan dan kata sandi. Kami akan membuatkan username unik untukmu.',
    },
});
</script>

<template>
    <Head title="Daftar Akun" />

    <Form
        v-bind="store.form()"
        :reset-on-success="['password', 'password_confirmation']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <div class="grid gap-2">
                <Label for="name">Nama Panggilan</Label>
                <Input
                    id="name"
                    type="text"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="nickname"
                    name="name"
                    maxlength="24"
                    placeholder="Contoh: Nadia"
                    aria-describedby="name-help"
                />
                <p id="name-help" class="text-xs text-muted-foreground">
                    Gunakan huruf dan angka saja (2–24 karakter). Tidak perlu
                    nama lengkap, email, alamat, atau nomor HP.
                </p>
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="class_code">Kode Kelas (Opsional)</Label>
                <Input
                    id="class_code"
                    type="text"
                    :tabindex="2"
                    name="class_code"
                    maxlength="32"
                    placeholder="Kosongkan jika belajar mandiri"
                    aria-describedby="class-code-help"
                />
                <p id="class-code-help" class="text-xs text-muted-foreground">
                    Isi jika guru memberikan kode kelas.
                </p>
                <InputError :message="errors.class_code" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Kata Sandi</Label>
                <PasswordInput
                    id="password"
                    required
                    :tabindex="3"
                    autocomplete="new-password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Konfirmasi Kata Sandi</Label>
                <PasswordInput
                    id="password_confirmation"
                    required
                    :tabindex="4"
                    autocomplete="new-password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button
                type="submit"
                class="sehati-btn-primary mt-1 w-full rounded-xl text-sm font-semibold"
                :tabindex="5"
                :disabled="processing"
                data-test="register-user-button"
            >
                <Spinner v-if="processing" />
                <span>Buat Akun &amp; Dapatkan Username</span>
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Sudah punya akun?
            <TextLink :href="login()" :tabindex="6" class="font-semibold">
                Masuk di sini
            </TextLink>
        </div>
    </Form>
</template>
