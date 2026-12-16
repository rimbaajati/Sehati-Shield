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

## 6. JourneyService & Rumus Progres (Prompt 2)
- `App\Services\JourneyService` menjadi satu-satunya sumber kebenaran aturan kunci perjalanan belajar. Status langkah (`selesai`, `berjalan`, `terkunci`) selalu diturunkan langsung dari data di basis data (`consents`, `assessments`, `module_progress`, `quiz_attempts`, `game_progress`, `modules`) dengan eager loading (`loadMissing`).
- **Rumus persentase progres keseluruhan (0–100):**
  `round(((pretestTerkirim ? 1 : 0) + (modulSelesai / 5) + (crosswordSelesai ? 1 : 0) + (posttestTerkirim ? 1 : 0)) / 4 * 100)`.
- **Ringkasan shared Inertia (`HandleInertiaRequests`):** `summaryForUser()` membagikan progres ringkas untuk peserta yang sudah menyetujui (`progressPercent` dan 4 penanda boolean), sedangkan peran `guru` dan `admin` mendapat `journey: null`.

## 7. Penegakan Aturan Kunci N-04 & Keadaan Terkunci Ramah N-05
- **N-04 (Route guard di server):** Middleware `EnsureJourneyStep` (`journey:{langkah}`) dipasang pada `/pretest`, `/belajar/{no}`, dan `/posttest` (serta seluruh endpoint simpan/kirim masing-masing pada tahap berikutnya).
  - Permintaan `GET` ke langkah yang masih terkunci diarahkan ke `/beranda` dengan flash `journey_lock` berisi alasan ramah remaja.
  - Permintaan `GET` ke `/pretest` atau `/posttest` yang sudah berstatus `submitted` diarahkan ke `/hasil` dengan flash `journey_lock` (tidak dapat dikerjakan ulang).
  - Permintaan non-`GET` (`POST`, `PUT`, `PATCH`, `DELETE`) ke langkah terkunci atau asesmen yang sudah terkirim ditolak dengan status HTTP `403` (JSON `{'message': ...}` untuk request JSON/XHR, respons `403` untuk Inertia/form).
  - Nomor modul di luar `1..5` (atau non-numerik) pada `/belajar/{no}` dijawab `404`.
- **N-05 (Halaman tab terkunci yang ramah tanpa bocor data isi):** Tab `/belajar` dan `/tts` tetap dapat dibuka oleh peserta yang sudah menyetujui, namun ketika langkahnya terkunci, kontroler hanya mengirim `locked: true`, `lockedReason`, dan tombol kembali ke `/beranda` (tanpa daftar/isi modul atau kata TTS). Tab `/hasil` terbuka bagi semua peserta yang sudah menyetujui untuk menampilkan progres dan ringkasan sementara.
- **Peran guru/admin:** Tidak memiliki perjalanan belajar maupun `BottomNav`; sementara diarahkan ke halaman `RolePlaceholder` dengan tombol `Keluar`.

## 8. Pembersihan Sisa Starter Kit & Perintah Lokal
- Sisa starter kit yang tidak dipakai di PRD (`HandleAppearance`, `useAppearance`, `useCurrentUrl`, `useInitials`, `ui/sidebar`, `ui/input-otp`, `ui/navigation-menu`, `ui/breadcrumb`, `views: true` bawaan Fortify yang mengekspos `/user/confirm-password`, serta `Features::updatePasswords()`) dihapus/dinonaktifkan; rute `/masuk` dan `/daftar` didefinisikan eksplisit pada `routes/web.php`.
- Perintah `sehati:progres` dan `sehati:reset` hanya berjalan pada `APP_ENV=local` dan menolak eksekusi di luar lingkungan `local`.

## 9. Asesmen Self-Efficacy Pretest & Posttest (Prompt 3)
- **Sumber kebenaran skala & butir:** Definisi skala (`scale_min`, `scale_max`, `scale_labels`) bersumber tunggal dari `App\Models\AssessmentItem` (`defaultScale()` dan kolom pada `assessment_items`).
- **Penghitungan skor (`App\Services\SelfEfficacyScorer`):**
  - Skor hanya dihitung di server dan tidak pernah diterima dari klien.
  - Skor butir normal = nilai jawaban; skor butir `is_reverse` = `(scale_min + scale_max) - nilai jawaban`.
  - Total = jumlah skor seluruh butir; rata-rata = `round(total / jumlah_butir, 2)`.
  - **Catatan penting:** aturan skor final wajib mengikuti ketentuan instrumen self-efficacy resmi saat instrumen tersebut diterima dari pemberi tugas/peninjau.
- **Versi instrumen & draft malas:** Kolom `assessments.instrument_version` diisi dari `config('sehati.instrument_version')` (awal: `placeholder-0`) saat draft pertama kali dibuat pada `PUT /pretest/jawaban` atau `PUT /posttest/jawaban` (`GET` tidak pernah membuat draft).
- **Simpan otomatis tanpa penyimpanan browser:** Komposabel `useAssessmentAutosave` mengirim jawaban per butir memakai klien HTTP resmi Inertia v3 (`http.getClient().request`) dengan antrean dan backoff retry **hanya di memori** (tidak menggunakan `localStorage` atau `sessionStorage` demi keamanan data kesehatan pada perangkat bersama).
- **Layar penutup netral (`/pretest/selesai`, `/posttest/selesai`):** Tidak memakai middleware `journey` yang mengalihkan `submitted` ke `/hasil`, tetapi memeriksa autentikasi, persetujuan, peran peserta, dan status `submitted` asesmen terkait.
- **Paket `laravel/passkeys`:** Tidak tercantum di `composer.json` proyek; hanya ada sebagai dependensi internal `laravel/fortify` di `composer.lock` dan seluruh fitur/rute/migrasi passkey tetap dinonaktifkan.

## 10. Modul Belajar: Kartu Materi & Kuis (Prompt 4)
- **Indeks posisi kartu 1-based:** `module_progress.last_card` dan `module_progress.furthest_card` memakai indeks berbasis 1 (`1` hingga `jumlahKartu`). Nilai `furthest_card` tidak pernah turun; untuk modul berjalan, posisi baru maksimal `furthest_card + 1` (tidak dapat melompati kartu), sedangkan modul yang sudah selesai boleh dibaca ulang bebas mulai dari kartu 1.
- **Durasi baca dihitung di server:** `ModuleService::estimateReadingMinutes()` menghitung total kata (judul, isi, poin kunci) seluruh kartu modul dengan kecepatan 200 kata per menit, dibulatkan ke atas, minimal 1 menit, dan tidak disimpan di basis data.
- **Pembukaan & penilaian kuis (`ModuleService`):**
  - Kuis (`GET /belajar/{no}/kuis` & `POST /belajar/{no}/kuis`) terkunci sampai `furthest_card` mencapai kartu terakhir (atau modul sudah selesai).
  - `GET /belajar/{no}` dan `GET /belajar/{no}/kuis` tidak pernah mengirim `correct_index` maupun `explanation` ke browser.
  - Jawaban kuis disimpan di state komponen (tanpa `localStorage`/`sessionStorage`) dan dikirim ke server sebagai peta `question_id => option_index` untuk dinilai di server.
  - Pengiriman kuis pertama yang sah menandai `module_progress.status = 'completed'` dan mengisi `completed_at` secara idempoten dengan `lockForUpdate()`; percobaan ulang hanya menambah baris baru di `quiz_attempts` (menyimpan `score`, `total_questions`, `answers`, `attempted_at`) tanpa mengubah `status` atau `completed_at`. Kuis tidak memiliki nilai kelulusan.
- **Simpan posisi di memori:** Komposabel `useModulePositionAutosave` mengirim `PUT /belajar/{no}/posisi` via `http.getClient()` dengan antrean backoff retry di memori (tanpa penyimpanan browser) dan menahan tombol **Mulai Kuis** pada kartu terakhir sampai posisi tersimpan di server.
