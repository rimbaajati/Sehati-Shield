# Catatan Keputusan Teknis & Produk (SEHATI)

Dokumen ini mencatat keputusan penting sejak inisialisasi proyek (Prompt 1) sesuai PRD v2.1.

## 1. Lingkungan & Versi Tumpukan Teknologi
- **Laravel:** Versi stabil terbaru yang kompatibel dengan PHP 8.4 (melalui starter kit resmi `laravel/vue-starter-kit`).
- **Frontend:** Inertia.js + Vue 3 (`<script setup>`) + TypeScript + Tailwind CSS (token Tailwind dipetakan ke CSS variables di `resources/css/theme.css`).
- **Database:** MySQL 8.0.30 (Laragon) dengan nama basis data lokal `sehati`.
- **Pengujian:** Pest (backend) dan Vitest (frontend).
- **Lokalisasi & Zona Waktu:** `APP_LOCALE=id`, `APP_FALLBACK_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `APP_TIMEZONE=Asia/Jakarta`.

## 2. Penggantian `profiles` dengan `users`
- Sesuai PRD bagian 11, tabel konseptual `profiles` diwujudkan langsung pada tabel `users` Laravel dengan kolom tambahan:
  - `username` (unik, dibentuk otomatis dari nama panggilan + 3 digit acak, misal `Nadia048`).
  - `nickname` (nama panggilan yang dimasukkan pengguna saat mendaftar).
  - `role` (`peserta` | `guru` | `admin`, default `peserta`).
  - `class_id` (nullable, merujuk ke `classes.id` dengan `nullOnDelete()`).
  - `email` (nullable, tidak diminta pada formulir pendaftaran atau login).

## 3. Autentikasi & Pemulihan Akun Tanpa Email
- Login memakai `username` dan kata sandi (bukan email).
- Fitur verifikasi email dan lupa kata sandi lewat email dinonaktifkan.
- Pemulihan kata sandi ditangani oleh guru/admin melalui perintah Artisan `sehati:reset-password` (tanpa memerlukan email).
- Pendaftaran menerima `nickname` (huruf dan angka, panjang 2-24 karakter), `password` (minimal 8 karakter + konfirmasi), dan `class_code` opsional (sesuai PRD A-06 agar peserta dapat terhubung ke kelas tanpa mengumpulkan data pribadi seperti nama asli, alamat, kontak, atau lokasi).
- Setelah berhasil mendaftar, peserta diarahkan ke `/persetujuan` dan aplikasi menampilkan `username` baru secara jelas (flash/session/prop) agar peserta tidak lupa.

## 4. Persetujuan (Consent) & Privasi
- Tabel `consents` mencatat `user_id`, `text_version`, `parental_consent_status` (`belum_ditentukan` | `tercatat`), dan `consented_at`.
- Selama mekanisme persetujuan orang tua/wali belum diputuskan (PRD bagian 17 pertanyaan terbuka #3), halaman `/persetujuan` menampilkan teks placeholder bertanda jelas `[PLACEHOLDER: mekanisme persetujuan orang tua/wali belum diputuskan]` dan menyimpan `parental_consent_status = 'belum_ditentukan'` beserta `text_version` dan `consented_at` ketika peserta menyetujui.
- Middleware `EnsureConsent` membatasi akses peserta (`role === 'peserta'`) yang belum memiliki persetujuan tercatat (`consented_at` terisi) sehingga hanya bisa mengakses `/persetujuan`, `/kebijakan-privasi`, dan `/keluar` (logout).
- Penghapusan akun dari halaman `/profil` mewajibkan konfirmasi kata sandi saat ini dan menghapus data pengguna secara tuntas melalui foreign key `onDelete('cascade')` (sedangkan `users.class_id` menggunakan `nullOnDelete()` agar penghapusan kelas tidak menghapus akun peserta).

## 5. Skema Database & Konten Placeholder
- Seluruh tabel konten (`modules`, `module_cards`, `quiz_questions`, `assessment_items`, `crossword_words`) dipisahkan dari data progres pengguna dan diisi melalui seeder.
- `quiz_attempts` merujuk langsung ke `user_id` (`onDelete('cascade')`) dan `module_number` (1-5) agar sejalan dengan tabel di PRD bagian 11 serta menjamin penghapusan akun yang bersih.
- `crossword_words` diisi dari daftar kata kandidat pada PRD bagian 10.1 dengan `row` dan `col` bernilai `NULL` karena penyusunan grid dikerjakan pada tahap TTS berikutnya.
- Tidak ada fakta medis final atau butir self-efficacy buatan sendiri; seluruh konten modul, kuis, dan asesmen menggunakan penanda `[PLACEHOLDER]` / `[BUTIR PLACEHOLDER n]`.
