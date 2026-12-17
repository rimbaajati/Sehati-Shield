<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import { Lock, User } from '@lucide/vue';
import AuthPillInput from '@/components/AuthPillInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';

defineOptions({
    layout: {
        title: 'Masuk',
        description: '',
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
        class="flex flex-col gap-4"
    >
        <div class="grid gap-3.5">
            <AuthPillInput
                id="username"
                label="Username"
                type="text"
                name="username"
                required
                autofocus
                :tabindex="1"
                autocomplete="username"
                placeholder="Username"
                help-id="username-help"
                help-text="Gunakan username yang dibuat saat pendaftaran. Contoh: Nadia048."
                :error="errors.username"
            >
                <template #icon>
                    <User class="size-4" />
                </template>
            </AuthPillInput>

            <AuthPillInput
                id="password"
                label="Kata Sandi"
                name="password"
                required
                password-toggle
                :tabindex="2"
                autocomplete="current-password"
                placeholder="Kata Sandi"
                :error="errors.password"
            >
                <template #icon>
                    <Lock class="size-4" />
                </template>
            </AuthPillInput>

            <Button
                type="submit"
                class="sehati-auth-pill-btn mx-auto mt-1 flex min-h-[44px] w-44 items-center justify-center gap-2 rounded-md border-2 border-[#111111] text-sm font-extrabold tracking-wider text-white uppercase shadow-[0_4px_0_#111111] transition-all hover:-translate-y-0.5 active:translate-y-[2px] active:shadow-[0_1px_0_#111111]"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                <span>MASUK</span>
            </Button>
        </div>

        <div class="text-center text-xs text-slate-500">
            Belum punya akun?
            <TextLink
                :href="register()"
                :tabindex="5"
                class="font-bold text-[#581c87] hover:text-[#7e22ce]"
            >
                Buat Akun
            </TextLink>
        </div>
    </Form>
</template>
