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

## 11. Teka-Teki Silang (TTS) - Prompt 5
- **Keputusan desain & keamanan:**
  - Huruf jawaban **tidak pernah** dikirim ke browser pada `GET /tts` maupun `POST /tts/periksa`, kecuali melalui tindakan yang sah (`POST /tts/hint` untuk satu huruf, `POST /tts/ungkap` saat Tampilkan Jawaban, atau papan yang sudah selesai pada `is_completed`).
  - Pemeriksaan (`POST /tts/periksa`), Hint (`POST /tts/hint`), penyelesaian (`PUT /tts/isi` / Hint terakhir), dan Tampilkan Jawaban (`POST /tts/ungkap`) dinilai penuh di server melalui `App\Services\CrosswordService` dan `App\Services\CrosswordLayout`. Klien tidak pernah mengirim status selesai.
  - Tombol **Periksa** tidak dibatasi jumlah pemakaiannya karena TTS adalah alat belajar untuk mengulang materi, bukan ujian (percobaan berulang boleh dipakai untuk memperbaiki kesalahan huruf).
  - Tombol **Hint** dibatasi `config('sehati.tts_hint_limit')` (default `3` huruf per percobaan) dan direset menjadi `0` ketika menekan **Ulangi**.
  - **Tampilkan Jawaban (F-12):** mengisi papan dan menandai `game_progress.revealed = true`. Selama `revealed` bernilai `true`, TTS tidak dapat diselesaikan; pemain harus menekan **Ulangi** dan mengisi sendiri. Aturan ini merupakan bagian alur belajar, bukan pengaman kecurangan.
  - Setelah selesai (`is_completed = true` dan `completed_at` terisi secara idempoten dengan `lockForUpdate()`), status selesai tidak pernah kembali. Tombol **Main lagi** memanggil `POST /tts/ulangi` untuk mengosongkan papan sebagai latihan tanpa mengubah `is_completed` atau `completed_at`.
- **Simpan otomatis di memori (F-14) & Input ponsel:**
  - `useCrosswordAutosave` mengirim batch perubahan sel ke `PUT /tts/isi` dengan debounce dan retry backoff di memori (tanpa `localStorage`/`sessionStorage`), serta menahan tombol **Periksa** dan **Hint** selama ada perubahan yang belum tersimpan.
  - Input ponsel menggunakan satu elemen `<input>` tersembunyi secara visual (bukan `display:none`) dengan sentinel `' '` dan penanganan `beforeinput` (`deleteContentBackward`) + `input` agar ketik dan Backspace stabil pada Chrome Android maupun Safari iOS.
- **Susunan Grid Final (`12 baris x 10 kolom`, batas maksimum `15 x 11`):**
  - Ketujuh kata awal pada PRD bagian 10.1 (`VIRUS`, `VAKSIN`, `HIGIENIS`, `CEGAH`, `NUTRISI` mendatar; `SERVIKS`, `KANKER` menurun) tidak dapat disusun saling terhubung tanpa membentuk deretan huruf tak terdaftar pada arah tegak lurus (karena 5 kata mendatar hanya tersedia memotong 2 kata menurun).
  - Oleh karena itu ditambahkan **1 kata kandidat minimal** dari daftar PRD bagian 10.1 yaitu **`SKRINING` (menurun)** sehingga terbentuk **8 kata** yang seluruhnya valid dan terhubung dalam `12 baris x 10 kolom`:

```text
    0 1 2 3 4 5 6 7 8 9
 0  . . . . S . K . . .
 1  . . . C E G A H . .
 2  . . . . R . N . . .
 3  . . . . V A K S I N
 4  . . S . I . E . . .
 5  . . K . K . R . . .
 6  V I R U S . . . . .
 7  . . I . . . . . . .
 8  . . N U T R I S I .
 9  . . I . . . . . . .
10  . . N . . . . . . .
11  H I G I E N I S . .
```

- **Daftar kata, posisi, dan petunjuk final `[PERLU TINJAUAN]`** (seluruh kata dan teks petunjuk ditandai perlu ditinjau ulang bersama peninjau konten/KBBI sebelum rilis):
  - **1 Menurun** - `SERVIKS` `(baris 0, kolom 4)`: "Nama lain leher rahim, bagian yang diserang kanker" `[PERLU TINJAUAN]`
  - **2 Menurun** - `KANKER` `(baris 0, kolom 6)`: "Penyakit akibat sel tumbuh tidak terkendali" `[PERLU TINJAUAN]`
  - **3 Mendatar** - `CEGAH` `(baris 1, kolom 3)`: "Tindakan lebih baik daripada mengobati" `[PERLU TINJAUAN]`
  - **4 Mendatar** - `VAKSIN` `(baris 3, kolom 4)`: "Pencegahan utama infeksi HPV yang diberikan lewat suntikan" `[PERLU TINJAUAN]`
  - **5 Menurun** - `SKRINING` `(baris 4, kolom 2)` *(kata kandidat tambahan minimal dari PRD 10.1)*: "Pemeriksaan kesehatan untuk mendeteksi kelainan leher rahim sejak dini" `[PERLU TINJAUAN]`
  - **6 Mendatar** - `VIRUS` `(baris 6, kolom 0)`: "Mikroorganisme penyebab utama kanker serviks (HPV)" `[PERLU TINJAUAN]`
  - **7 Mendatar** - `NUTRISI` `(baris 8, kolom 2)`: "Asupan makanan bergizi yang menjaga daya tahan tubuh" `[PERLU TINJAUAN]`
  - **8 Mendatar** - `HIGIENIS` `(baris 11, kolom 0)`: "Menjaga kebersihan organ intim termasuk perilaku ini" `[PERLU TINJAUAN]`
- **Kartu penjelasan edukatif (`crossword_facts`):** 3 kartu sementara bertanda `[PLACEHOLDER]` menunggu konten final.

## 12. Navigasi Responsif Mobile & Desktop (Opsi 1)
- **Navigasi bawah khusus mobile (`< 768 px`):** `BottomNav.vue` diberi kelas `md:hidden` agar hanya tampil pada layar ponsel dan tidak muncul pada tablet/desktop.
- **Navigasi atas desktop (`>= 768 px`):** `DesktopNav.vue` (`hidden md:block`) menampilkan 4 tab utama (`Beranda`, `Belajar`, `TTS`, `Hasil`) di bawah header gradasi SEHATI menggunakan sumber konfigurasi bersama `useMainNav.ts`.
- **Sinkronisasi reaktif tata letak persisten:** `AppLayout.vue` meneruskan `activeTab` (berbasis `page.component`), `currentPath` (`page.url`), dan `journeySummary` (`page.props.journey`) ke `DesktopNav` serta `BottomNav` agar tab aktif selalu diperbarui saat berpindah halaman via Inertia tanpa remount, serta menampilkan penanda gembok kecil saat `Belajar` atau `TTS` masih terkunci.
- **Halaman fokus & footer:** Keduanya hanya tampil pada `Beranda`, `Belajar`, `Tts`, dan `Hasil` untuk peran `peserta`; pada layar `>= md`, footer *Kebijakan Privasi* tetap ditampilkan dan lebar wadah diperluas ke `max-w-4xl`.

## 13. Tema Visual Cartoon Glossy Multi-Warna (Permintaan Pengguna - Opsi B)
- Atas permintaan pengguna, palet tema diperbarui dari gaya putih-pink lembut pada PRD bagian 12 menjadi gaya **cartoon glossy multi-warna** (header gradasi oranye-kuning, tombol utama pink-magenta glossy 3D dengan efek tekan, aksen teal-aqua pada progress bar dan panel info, kartu hijau emerald untuk status selesai, garis tepi kartun tebal `--color-cartoon-outline`, serta sorotan sel TTS kuning emas + aqua).
- Seluruh perubahan warna, bayangan 3D, dan garis tepi dikelola terpusat di `resources/css/theme.css` dan `resources/css/app.css` (tanpa menulis warna literal di dalam komponen Vue), sambil menjaga permukaan isi kartu tetap terang demi kontras dan keterbacaan materi kesehatan.

## 14. Tata Letak Bento Grid pada Beranda
- **Tata letak Bento SEHATI (`Beranda.vue` & `AppLayout.vue` `max-w-5xl`):**
  - Baris sapaan atas (`Halo, {Nama}`, tagline, `@username`, kelas, dan tautan `Privasi`).
  - Baris Hero Bento 2 kolom (`lg:grid-cols-12`): kartu besar sorotan langkah aktif sekarang (`Lanjut ->`) + 2 kartu samping berisi total kemajuan (`ProgressBar`) dan ringkasan modul.
  - Baris 4 kartu sejajar (`Perjalanan Belajarmu`: `sm:grid-cols-2 lg:grid-cols-4`) memakai `JourneyCard.vue` vertikal.
  - Baris Bento bawah: kartu catatan semangat dengan tautan akun & privasi + 4 pintasan cepat (`Belajar`, `TTS`, `Hasil`, `Profil`) + kartu peta 5 modul.
  - Ilustrasi Beranda memakai 3 gambar kartun lokal yang disimpan di `storage/app/public/images/` (`sehati-klinik.jpg`, `sehati-belajar.jpg`, `sehati-sehat.jpg`) dan ditautkan melalui `php artisan storage:link` ke `/storage/images/...`, dengan overlay keterbacaan `.sehati-hero-scrim`, `.sehati-teal-scrim`, dan `.sehati-light-scrim` di `resources/css/app.css`.
  - Tetap memakai seluruh data `JourneyService` yang sudah dikirim `BerandaController` tanpa menambah query database atau elemen fiktif di luar lingkup PRD.

## 15. Ikon SVG Kartun Terpusat (`CartoonIcon.vue`)
- **Cara 1 dipilih:** Menambahkan `CartoonIcon.vue` berisi 11 ikon SVG kartun (*home, book, puzzle, chart, award, lock, check, sparkles, user, shield, compass*) dengan garis tepi `var(--color-cartoon-outline)` dan warna isian CSS variables `--color-icon-*` di `resources/css/theme.css`.
- Digunakan pada navigasi utama (`BottomNav`, `DesktopNav`), header/footer (`AppLayout`), `JourneyCard`, `Beranda`, `Belajar`, `Tts`, `Hasil`, dan `QuizResult`, sementara ikon mikro utilitas tetap memakai `@lucide/vue` agar tetap tajam pada ukuran kecil.

## 16. Instrumen Resmi Self-Efficacy (Lismidiati et al., 2022)
- **23 butir pernyataan & skala Likert `STS–SS`:** `ContentSeeder::seedAssessmentItems()` diperbarui dari 3 butir placeholder menjadi 23 pernyataan *favorable* (`is_reverse = false`) dari **Kuesioner Self-Efficacy Remaja (Lismidiati et al., 2022)** dengan skala `1–5` (`Sangat Tidak Setuju`, `Tidak Setuju`, `Ragu-ragu`, `Setuju`, `Sangat Setuju`) pada `AssessmentItem::DEFAULT_SCALE_LABELS`.
- **Versi instrumen:** `config/sehati.php` (`instrument_version`) diperbarui ke `'lismidiati-2022-v1'`.
- **Ambang kategori penelitian (`< 72,9` rendah; `>= 72,9` tinggi; total `23–115`):** disimpan untuk keperluan analisis/rekap guru & peneliti dan tidak ditampilkan sebagai label lulus/gagal di layar peserta. Field *Riwayat vaksinasi HPV* pada lembar karakteristik PDF belum ditambahkan sampai diputuskan perlunya pengumpulan data kesehatan tambahan tersebut.

## 17. Materi Resmi Crossword Puzzle Pencegahan Kanker Serviks (20 Kata)
- **Penggantian kata placeholder:** `ContentSeeder::seedCrosswordWords()` diperbarui dari 8 kata placeholder PRD menjadi seluruh 20 kata dan petunjuk resmi dari dokumen *Materi Crossword Puzzle Kanker Serviks* (`PENCEGAHAN`, `HPV`, `SEHAT`, `KEYAKINAN`, `RAHIM`, `PASANGAN`, `SKRINING`, `SERVIKS`, `TEMAN`, `GURU`, `KANKER`, `ROKOK`, `DOKTER`, `INFEKSI`, `KEKEBALAN`, `REMAJA`, `EDUKASI`, `VAKSIN`, `ORANGTUA`, `INFORMASI` - semua huruf kapital tanpa spasi, `ORANGTUA` gabungan).
- **Batas grid & layout aktif:** Karena 20 kata dengan panjang hingga 10 huruf tidak muat dalam batas awal `15 × 11`, `CrosswordLayout::MAX_ROWS` dinaikkan ke `18` dan `MAX_COLS` ke `15`. Susunan tervalidasi menggunakan ukuran `17 baris × 15 kolom` yang terhubung menjadi satu kesatuan.
- **Tampilan papan responsif:** `Board.vue` menjaga ukuran sel minimal agar nyaman diketuk dan membungkus grid di dalam kontainer `overflow-x-auto` (`max-w-[580px]` pada desktop) saat `grid.cols > 11` sehingga bebas overflow halaman di layar `360 px`.
- **Penilaian jumlah kata benar (1 poin per kata):** `CrosswordLayout::countCorrectWords()` dan `CrosswordService::checkEntries()` menghitung `correctWords` dan `totalWords` untuk ditampilkan di umpan balik tombol *Periksa* (`Tts.vue`) dan kartu selesai (`20 dari 20 kata`) tanpa membocorkan huruf jawaban.

## 18. Panel Admin MVP - Fase A–E (Prompt 6)
- **Keputusan #1 dijawab: Inertia native, bukan Filament.** Panel admin dibangun di atas Vue 3 + Inertia yang sudah ada agar tema (`theme.css`, `CartoonIcon`), Policy, dan Form Request dipakai ulang tanpa dependensi PHP baru.
- **Keputusan #2 dijawab: kode anonim `P-0001`** (`ExportService::anonymizedCode()`, `str_pad(user_id, 4)`), dipakai konsisten di seluruh CSV dan di layar admin.
- **Keputusan #3: belum ada super admin.** Manajemen akun guru/admin tetap lewat seeder/Artisan sampai Fase C.
- **Keputusan #4: admin tidak melihat jawaban butir per peserta di UI.** Hanya agregat skor; butir tersedia lewat ekspor anonim (`butir`).
- **Keputusan #6: ekspor tidak pernah memuat username/nickname/nama kelas/kode kelas.** Diuji `ExportAnonymizationTest`.
- **Keputusan #7: retensi `audit_logs` 3 tahun**, dipangkas lewat command terjadwal (belum dibuat pada tahap ini).
- **Keputusan #8: guru tidak memakai panel admin.** Guru tetap di `RolePlaceholder` sampai dasbor guru dibangun terpisah (PRD D-03).
- **Middleware `role`** (`App\Http\Middleware\EnsureRole`) menjadi gerbang tunggal seluruh rute `/admin/*`; guru dan peserta menerima 403 (diuji lewat data provider `AdminAccessTest`).
- **Admin diarahkan ke `/admin`** dari `/beranda`; guru tetap melihat `RolePlaceholder`.
- **Tabel baru:** `audit_logs` (tanpa `updated_at`, tidak ada rute hapus) dan `settings`. `content_reviews` dan `published_at` ditunda ke Fase F/G.
- **Pengaturan yang sudah mengikat perilaku (bukan sekadar disimpan):**
  - `modules_sequential` dibaca `JourneyService::forUser()` sehingga melonggarkan kunci modul membuka modul 2–5 setelah pretest, dan middleware `journey:modul` ikut mengizinkan. Diuji `SettingsEffectTest`.
  - `tts_hint_limit` dibaca `CrosswordService::hintLimit()` dengan fallback `config('sehati.tts_hint_limit')`.
- **Cache pengaturan per-permintaan:** `App\Services\SettingsStore` diikat sebagai `scoped` di `AppServiceProvider` sehingga reset otomatis tiap request dan tiap tes (bukan static cache, yang bocor antar-tes). Anggaran query Beranda dinaikkan dari 10 ke 11 untuk satu query pengaturan yang di-cache.
- **Ambang 72,9 memakai `total_score`** (rentang 23–115), bukan `average_score`; hanya tampil di panel admin/peneliti.
- **Angka dasbor dan ekspor berasal dari satu sumber** (`AdminMetricsService`), sehingga tidak mungkin berbeda.
- **Throttle baru:** `admin-export` (10/menit) dan `admin-password-reset` (10/menit).
- **Kata sandi hasil reset tidak pernah** dikirim balik ke klien maupun dicatat di `audit_logs` (diuji).
- **Cakupan yang sudah jadi:** Dasbor, Peserta (daftar/detail/reset/hapus), Kelas (CRUD), Rekap, 5 ekspor CSV + jejak audit, Persetujuan, Log Aktivitas, Pengaturan, dan 5 halaman Konten hanya-baca.
- **Belum dikerjakan (Fase F/G):** CRUD konten, `content_reviews`, `published_at`, command pemangkas audit, dasbor guru.
- **Pembersihan file mati (audit 2026-12-17).** Dihapus: `RedirectNonParticipant` (middleware tak terdaftar & tak dipakai), `SubmitModuleQuizRequest` (rute kuis pilihan ganda sudah dihapus), `components/ChoiceQuestion.vue` (komponen kuis pilihan ganda, hanya direferensikan tesnya sendiri), `components/admin/FilterBar.vue` (tak pernah dipakai), `scripts/deploy.sh` (duplikat `deploy.sh` di root), tipe `QuizQuestionPublic`/`QuizResultItem`/`QuizResultData`, `public/hot`, dan isi `storage/logs/laravel.log`.
- **Bug data yang ditemukan saat audit itu diperbaiki:** `jumlahSoal`/`questionCount` modul masih dihitung dari `quiz_questions` (kuis pilihan ganda yang sudah pensiun) sehingga halaman TTS menampilkan "3 soal" padahal papannya 4 kata. Sekarang dihitung dari kata TTS lewat relasi `Module::crosswordWords()` + `withCount`, **tanpa menambah query** (anggaran query Beranda tetap 11). Dikunci tes `ModuleQuizCountTest`.
- **Target deploy yang dipilih: aaPanel** (permintaan pengguna). Panduan lengkap ada di `docs/DEPLOY_AAPANEL.md` dan skrip update di `deploy.sh`. Poin paling mudah salah: **document root wajib `/public`**, `php artisan storage:link` wajib dijalankan (gambar Beranda), dan seeder lokal tidak berjalan karena `APP_ENV=production`.
- **Build untuk Cloudflare Pages tidak boleh bergantung pada PHP.** Plugin `@laravel/vite-plugin-wayfinder` memanggil `php artisan wayfinder:generate` saat build, sedangkan image build Cloudflare hanya berisi Node, sehingga build gagal (`/bin/sh: 1: php: not found`). Perbaikan: `vite.config.ts` melewati plugin bila `php -v` gagal (dapat dipaksa dengan `SKIP_WAYFINDER=1` / `WAYFINDER_FORCE=1`), dan direktori hasil generate (`resources/js/actions`, `resources/js/routes`, `resources/js/wayfinder`) **di-commit** (dihapus dari `.gitignore`). Konsekuensinya: setiap ada rute/controller baru, jalankan `php artisan wayfinder:generate --with-form` di lokal lalu commit.
- **Cloudflare Pages bukan host Laravel.** Pages hanya menyajikan berkas statis; aplikasi ini butuh PHP, MySQL, dan session. Build yang sekarang lolos hanya menghasilkan aset `public/build`, bukan aplikasi yang berjalan. Rujukan: `docs/DEPLOY_CLOUDFLARE.md`.
- **Kuis tiap modul kini berupa TTS (permintaan pengguna).** Alur perjalanan menjadi **Pretest → 5 Modul (masing-masing ditutup kuis TTS) → Posttest**. Langkah TTS mandiri dihapus: `JourneyService` tinggal 3 langkah, rumus progres menjadi `(pretest + modul/5 + posttest) / 3`, dan posttest terbuka setelah kelima modul selesai.
- **Kata TTS dibagi 4 per modul** dari 20 kata resmi yang sudah ada (tidak menambah konten baru). Susunan tiap papan ditemukan lewat pencarian otomatis dan **divalidasi `CrosswordLayout`** sebelum dipakai; seeder tetap memvalidasi ulang setiap kali dijalankan. Papan per modul: 1) SERVIKS/RAHIM/KANKER/INFEKSI, 2) PENCEGAHAN/GURU/HPV/DOKTER, 3) ROKOK/KEKEBALAN/KEYAKINAN/SEHAT, 4) PASANGAN/SKRINING/REMAJA/INFORMASI, 5) TEMAN/EDUKASI/ORANGTUA/VAKSIN.
- **Ambang lulus kuis TTS = 80% kata benar** (keputusan pengguna, dapat diubah admin lewat `tts_passing_percent` di halaman Pengaturan). Modul selesai hanya jika ambang tercapai; percobaan tetap dicatat walau belum lulus.
- **Skema:** `crossword_words.module_number` (unik per `module_number+number+direction`), `game_progress.module_number` dengan unik `user_id+game_type+module_number`. Migrasi idempoten karena index unik lama dipakai foreign key `user_id` (foreign key dilepas lalu dipasang kembali).
- **Rute TTS menjadi `/tts` (daftar kuis modul) dan `/tts/{no}` (papan modul)**, dengan aksi `isi|periksa|hint|ungkap|ulangi` per modul. Rute kuis pilihan ganda `/belajar/{no}/kuis*`, `Belajar/Quiz.vue`, dan `Belajar/QuizResult.vue` dihapus. Tab TTS hanya terkunci sebelum pretest.
- **Penilaian tetap di server:** `POST /tts/{no}/periksa` mencatat percobaan kuis dan menyelesaikan modul bila ambang tercapai; huruf jawaban tidak pernah dikirim ke browser.
- **Halaman Guru dibangun terpisah dari panel admin** (permintaan pengguna), sesuai PRD D-03 dan keputusan #8 di rencana admin. Rute `/guru/*` dijaga middleware `role:guru`; peserta dan admin menerima 403.
- **Batas data lewat `App\Services\Guru\GuruScope`:** setiap query guru dibatasi `class_ids` miliknya. `AdminMetricsService` dan `ExportService` menerima filter `class_ids` sehingga angka guru memakai perhitungan yang sama dengan admin tetapi tidak pernah melebar ke kelas lain (diuji: guru A tidak melihat peserta guru B, dan filter `?class_id=` kelas asing dijawab 403).
- **Guru melihat skor agregat, bukan jawaban butir.** Detail peserta hanya memuat status, total, dan rata-rata; `item_number` tidak pernah ada di respons (diuji).
- **Ekspor guru memakai generator yang sama dengan admin** (`ExportService`), dengan kode anonim `P-0001` dan hanya jenis `peserta`, `kuis`, `tts`, `rekap-kelas` (`butir` khusus admin). Setiap unduhan dicatat dengan `cakupan: guru` dan `class_ids`.
- **Guru tanpa kelas** melihat dasbor kosong dengan pesan untuk menghubungi admin, dan ekspornya dijawab 403.
- **`BerandaController`** kini mengarahkan guru ke `guru.dashboard` (sebelumnya `RolePlaceholder`); `RolePlaceholder` tidak lagi dipakai untuk guru.
- **Layout guru** (`GuruLayout.vue`) meniru pola admin: header gradasi + nav atas + dropdown profil yang sama (`AdminProfileMenu.vue` dipakai ulang).
- **Menu `Pengaturan` dihapus dari nav atas** (permintaan pengguna); kini hanya dapat dibuka dari dropdown profil. Nav atas tinggal 7 item: Dasbor, Peserta, Kelas, Rekap, Ekspor, Konten, Persetujuan. Tombol profil diberi keadaan aktif (`aria-current`, latar lebih terang) saat `/admin/profil` atau `/admin/pengaturan` sedang dibuka, agar tidak ada halaman tanpa penanda navigasi. Dikunci tes `adminLayout.test.ts`.
- **Log Aktivitas menjadi tab di halaman Pengaturan** (permintaan pengguna), bukan menu tersendiri. `/admin/pengaturan` merender dua tab: **Pengaturan Pembelajaran** dan **Log Aktivitas** (data log, filter aktor/aksi, dan paginasi `log_page` dikirim `SettingController@edit`). Menu `log` dihapus dari navigasi atas (kini 8 item) dan komponen `pages/Admin/Logs/Index.vue` dihapus. Rute lama `GET /admin/log` tetap ada sebagai pengalihan ke `admin.settings.edit` agar bookmark tidak rusak - dikunci tes.
- **Navigasi panel admin memakai nav atas, bukan sidebar** (permintaan pengguna): pola sama dengan `DesktopNav` peserta (`border-b-2 border-cartoon-outline`, item aktif `bg-status-active-bg`, ikon `CartoonIcon`, `aria-current`), digeser horizontal pada layar sempit. Dikunci tes `adminLayout.test.ts` (tidak boleh ada `<aside>`).
- **Profil admin berupa dropdown di header** (permintaan pengguna): tombol berisi inisial + nama tampilan + chevron membuka menu `AdminProfileMenu.vue` dengan tiga item - **Profil**, **Pengaturan**, **Keluar**. Tombol Keluar yang berdiri sendiri di header dihapus agar tidak duplikatif. Menu memakai `ui/dropdown-menu` (reka-ui) yang sudah ada di starter kit dengan `align="end"` dan target ketuk 44 px. `/admin/profil` (`Admin\ProfileController`) menampilkan username, peran, nama tampilan, tanggal daftar, jumlah aktivitas, dan aktivitas terakhir. `/admin/profil` (`Admin\ProfileController`) menampilkan username, peran, nama tampilan, tanggal daftar, jumlah aktivitas, dan aktivitas terakhir.
- **Form profil admin hanya menerima `name`.** `role` tidak dapat diubah lewat panel (diuji). Penghapusan akun admin sendiri memerlukan `current_password` (`DeleteAdminAccountRequest`); `audit_logs.actor_id` memakai `nullOnDelete()` sehingga jejak audit admin yang dihapus tetap tersimpan dengan `actor_username` sebagai arsip.

