<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';

defineOptions({
    layout: {
        title: 'Masuk ke SEHATI',
        description:
            'Masukkan username dan kata sandimu untuk melanjutkan belajar.',
    },
});

defineProps<{
    status?: string;
}>();
</script>

<template>
    <Head title="Masuk" />

    <div
        v-if="status"
        role="status"
        class="mb-4 rounded-xl border border-status-done-border bg-status-done-bg p-3 text-sm font-medium text-status-done-text"
    >
        {{ status }}
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <div class="grid gap-2">
                <Label for="username">Username</Label>
                <Input
                    id="username"
                    type="text"
                    name="username"
                    required
                    v-focus
                    :tabindex="1"
                    autocomplete="username"
                    placeholder="Contoh: Nadia048"
                    aria-describedby="username-help"
                />
                <p id="username-help" class="text-xs text-muted-foreground">
                    Gunakan username yang dibuat saat pendaftaran.
                </p>
                <InputError :message="errors.username" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Kata Sandi</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center">
                <Label
                    for="remember"
                    class="flex min-h-[44px] items-center gap-2.5 text-sm text-foreground"
                >
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Tetap masuk di perangkat ini</span>
                </Label>
            </div>

            <div
                class="rounded-xl border border-info-border bg-info-bg p-3 text-xs leading-relaxed text-info-text"
            >
                Lupa kata sandi? Hubungi guru atau admin sekolahmu untuk
                membantu mereset kata sandi akunmu.
            </div>

            <Button
                type="submit"
                class="sehati-btn-primary mt-1 w-full rounded-xl text-sm font-semibold"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                <span>Masuk</span>
            </Button>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Belum punya akun?
            <TextLink :href="register()" :tabindex="5" class="font-semibold">
                Daftar sekarang
            </TextLink>
        </div>
    </Form>
</template>
