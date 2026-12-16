<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { useTemplateRef } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/ProfileController';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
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
import { Label } from '@/components/ui/label';

const passwordInput = useTemplateRef('passwordInput');
</script>

<template>
    <div class="space-y-4">
        <div class="space-y-1">
            <h2 class="text-lg font-semibold text-foreground">Hapus Akun</h2>
            <p class="text-sm text-muted-foreground">
                Menghapus akun akan menghapus permanen seluruh data belajarmu.
            </p>
        </div>

        <div
            class="space-y-4 rounded-xl border border-danger-border bg-danger-bg p-4"
        >
            <div class="space-y-1 text-danger-text">
                <p class="text-sm font-semibold">Perhatian</p>
                <p class="text-xs leading-relaxed">
                    Tindakan ini tidak dapat dibatalkan. Semua data pretest,
                    posttest, progres modul, kuis, permainan, dan persetujuan
                    akan terhapus permanen.
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button
                        variant="destructive"
                        class="min-h-[44px] rounded-xl font-semibold"
                        data-test="delete-user-button"
                    >
                        Hapus Akun Permanen
                    </Button>
                </DialogTrigger>

                <DialogContent>
                    <Form
                        v-bind="ProfileController.destroy.form()"
                        reset-on-success
                        @error="() => passwordInput?.focus()"
                        :options="{
                            preserveScroll: true,
                        }"
                        class="space-y-5"
                        v-slot="{ errors, processing, reset, clearErrors }"
                    >
                        <DialogHeader class="space-y-2">
                            <DialogTitle>
                                Yakin ingin menghapus akunmu?
                            </DialogTitle>
                            <DialogDescription>
                                Seluruh data belajarmu akan dihapus permanen
                                dari SEHATI. Masukkan kata sandimu untuk
                                mengonfirmasi penghapusan akun.
                            </DialogDescription>
                        </DialogHeader>

                        <div class="grid gap-2">
                            <Label for="delete_account_password">
                                Kata Sandi
                            </Label>
                            <PasswordInput
                                id="delete_account_password"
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
                                data-test="confirm-delete-user-button"
                            >
                                Ya, Hapus Akun Saya
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>
