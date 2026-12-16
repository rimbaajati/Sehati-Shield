# Rencana Pembangunan Panel Admin — SEHATI

Versi 1.1 · 16 Desember 2026 · Acuan: `docs/PRD_Sehati_Shield_v2.md` (v2.1) + `docs/KEPUTUSAN.md`
Status: **Fase A–E SELESAI** (Dasbor, Peserta, Kelas, Rekap, Ekspor, Persetujuan, Log, Pengaturan, Konten hanya-baca) · Fase F–H belum
Lingkup: peran `admin`; dasbor `guru` tetap terpisah (PRD D-03)

---

## 1. Maksud Dokumen

Dokumen ini menjawab tiga pertanyaan:

1. **Admin bisa ngapain saja** — daftar kemampuan (permission) per objek data.
2. **Fitur apa saja** yang dibangun, dengan prioritas Wajib / Sebaiknya / Fase 2.
3. **Bagaimana urutan pembangunannya** (rute, controller, halaman, tabel baru, tes, estimasi).

Dokumen ini sengaja dibatasi pada **panel admin**. Dasbor guru penuh (PRD Fase 2) hanya disentuh pada bagian yang berbagi komponen dengan admin, karena PRD §4 memisahkan tegas: guru = agregat kelasnya, admin/peneliti = konten + ekspor data teranonimkan (D-03).

---

## 2. Dasar dari PRD dan Keputusan yang Sudah Ada

| Acuan | Isi | Implikasi ke panel admin |
| --- | --- | --- |
| PRD §4 | "Admin / peneliti: mengelola konten dan mengekspor data teranonimkan untuk analisis." | Dua pilar: **manajemen konten** + **ekspor/analitik anonim**. |
| PRD D-03 | Guru hanya melihat agregat kelasnya; admin/peneliti mengekspor data dengan pengenal teranonimkan. | Ekspor **wajib** memakai kode anonim (`P-0001`), bukan `username`/`nickname`. |
| PRD D-06 | Penghapusan akun menghapus data dalam jangka waktu yang ditetapkan dan tercatat. | Admin butuh **jejak audit** atas penghapusan atas permintaan. |
| PRD D-08 | "Pencadangan basis data berkala dan pembatasan akses admin." | Akses admin dibatasi middleware + audit log + tanpa impor data pribadi. |
| PRD A-04 | Bukti persetujuan (versi teks + waktu) tersimpan. | Halaman **Persetujuan** untuk meninjau ketercatatan consent (read-only). |
| PRD A-07 | Pemulihan kata sandi lewat guru/admin (tanpa email). | Admin punya aksi **Reset kata sandi** dari UI (memakai logika `sehati:reset-password`). |
| PRD H-05 | Rekap guru/admin: jumlah peserta per langkah, rata-rata pretest/posttest per kelas, ekspor CSV tanpa nama asli. | Inti MVP admin = **Dasbor + Peserta + Kelas + Rekap + Ekspor**. |
| PRD §6 | "Modul dibuka berurutan... Keputusan ini dapat dilonggarkan lewat pengaturan." | Butuh halaman **Pengaturan pembelajaran** (satu saklar: kunci berurutan ya/tidak). |
| PRD M-08, §10 | Seluruh konten wajib ditinjau pihak berwenang; konten awalnya placeholder. | Admin butuh **status tinjauan konten** (`[PERLU TINJAUAN]`, `[PLACEHOLDER]`) yang terlihat dan bisa ditandai. |
| PRD §13 | Konten disimpan di basis data agar "siap untuk panel admin di Fase 2 (opsi: Filament)". | Konten **sudah** di DB (`modules`, `module_cards`, `quiz_questions`, `assessment_items`, `crossword_words`, `crossword_facts`) — panel admin tinggal dibangun di atasnya. |
| PRD §16 | Panel admin (Filament) dan dasbor guru lanjutan dijadwalkan **Fase 2**. | Boleh dicicil: analitik lebih dulu (nilai penelitian), CRUD konten menyusul. |

---

## 3. Kondisi Kode Saat Ini (Fakta, Bukan Asumsi)

Hasil pembacaan kode per 16 Des 2026:

| Aspek | Keadaan | Konsekuensi |
| --- | --- | --- |
| Peran | `User::ROLE_PESERTA/ROLE_GURU/ROLE_ADMIN`, helper `isParticipant()/isTeacher()/isAdmin()` | Fondasi peran sudah ada. |
| Halaman guru/admin | `BerandaController` mengembalikan `RolePlaceholder.vue` untuk non-peserta | **Belum ada panel admin sama sekali.** |
| Middleware | `consent`, `journey` (`EnsureJourneyStep`) | **Belum ada** middleware `role`. |
| Policy | 7 policy peserta (`AssessmentPolicy`, `SchoolClassPolicy`, dst.) | `SchoolClassPolicy` sudah mengizinkan `isAdmin()`; sisanya peserta-only. |
| Konten | Diisi `ContentSeeder` (5 modul × 3 kartu, kuis, 23 butir instrumen, 20 kata TTS, 3 fakta) — masih placeholder | Panel admin harus bisa menampilkan penanda placeholder. |
| Reset kata sandi | Hanya via Artisan `sehati:reset-password` | UI admin belum ada. |
| Ekspor | Belum ada | Harus dibangun dari nol. |
| Audit log | Belum ada | Harus dibangun (D-08). |
| Pengaturan | Hanya `config/sehati.php` (env) | Butuh tabel `settings` agar bisa diubah admin tanpa deploy. |
| Navigasi | `BottomNav`/`DesktopNav` khusus peserta | Panel admin butuh layout sendiri (sidebar) — tidak memakai nav peserta. |

---

## 4. Prinsip Rancangan

1. **Server-side authorization, tanpa kecuali.** Setiap rute `/admin/*` dilindungi middleware `role:admin`; setiap aksi destruktif memakai Policy + Form Request. Tidak ada pengecekan "hanya di tampilan".
2. **Read-only secara default.** Admin **tidak** mengubah progres belajar peserta. Data penelitian harus utuh; satu-satunya mutasi atas data peserta adalah **hapus akun** dan **reset kata sandi**, keduanya tercatat.
3. **Anonimisasi di lapisan ekspor, bukan di lapisan simpan.** Baris tetap memakai `user_id` internal; file ekspor memakai `kode_peserta = 'P-'.str_pad(id, 4)`. Tidak ada kolom `username`, `nickname`, `class_code` di CSV default.
4. **Minimalis data (D-01).** Admin tidak diberi kemampuan menambah data pribadi baru (nama asli, kontak, alamat). Tidak ada fitur impor peserta dari spreadsheet berisi identitas.
5. **Terlihat, bukan hanya benar.** Semua status tinjauan konten (`[PLACEHOLDER]`, `[PERLU TINJAUAN]`) ditampilkan sebagai lencana agar tidak ada konten draf yang lolos tanpa sadar.
6. **Audit dulu, fitur kemudian.** `audit_logs` dibangun pada Fase A sehingga Fase B tidak perlu retrofit.
7. **Konsisten dengan tema.** Panel admin memakai Inertia + Vue yang sama (`theme.css`, `CartoonIcon`), bukan framework admin terpisah — lihat §16 keputusan #1.

---

## 5. Matriks Peran & Hak Akses

| Objek / Aksi | Peserta | Guru | Admin | Catatan |
| --- | --- | --- | --- | --- |
| Perjalanan belajar sendiri | penuh | — | — | `JourneyService` hanya untuk peserta. |
| Lihat daftar peserta | — | kelas sendiri | semua | Guru dibatasi `class_id`. |
| Lihat detail peserta (progres, skor) | — | agregat kelas saja (D-03) | per peserta | Detail per butir menyusul keputusan #4. |
| Lihat username peserta | — | ✅ (kelas sendiri) | ✅ | Diperlukan untuk bantuan reset kata sandi. |
| Reset kata sandi peserta | — | kelas sendiri | ✅ | Audit log wajib. |
| Hapus akun peserta | akun sendiri (`/profil`) | — | ✅ atas permintaan | Audit log wajib (D-06). |
| Kelola kelas | — | kelas sendiri | ✅ semua | `SchoolClassPolicy` sudah mendukung `isAdmin()`. |
| Lihat rekap & statistik | — | kelas sendiri | semua | Lihat §8.5. |
| Ekspor CSV | — | kelas sendiri (anonim) | semua (anonim) | Kolom identitas tidak disertakan. |
| Lihat konten (modul/kuis/instrumen/TTS) | baca saat belajar | ✅ | ✅ | Admin melihat versi penuh termasuk kunci jawaban. |
| Ubah konten | — | — | ✅ (Fase B) | Wajib tercatat + status tinjauan. |
| Atur pengaturan pembelajaran | — | — | ✅ | Saklar kunci modul (§8.9). |
| Lihat audit log | — | — | ✅ | Read-only, tidak bisa dihapus dari UI. |
| Kelola akun guru/admin lain | — | — | ✅ (Fase C) | Perlu keputusan #3 (super admin). |

**Keputusan yang diambil di dokumen ini:** panel admin **tidak** memberi akses baca ke tabel `assessment_answers` per butir di UI (hanya agregat skor). Alasan: PRD D-03 dan semangat D-01; data butir tetap diekspor dalam bentuk anonim lewat §8.6.

---

## 6. Peta Halaman (Information Architecture)

```mermaid
flowchart TD
    L[Login] --> A[/admin — Dasbor/]
    A --> D1[Peserta]
    D1 --> D2[Detail Peserta]
    A --> K[Kelas]
    A --> R[Rekap & Statistik]
    A --> E[Ekspor Data]
    A --> C[Konten]
    C --> C1[Modul & Kartu]
    C --> C2[Kuis]
    C --> C3[Instrumen Self-Efficacy]
    C --> C4[TTS: Kata & Fakta]
    A --> P[Persetujuan]
    A --> S[Pengaturan]
    A --> G[Log Aktivitas]
    A --> O[Akun Admin]
```

**Layout:** `AdminLayout.vue` — sidebar kiri (desktop `>= 768px`) / sheet drawer (mobile), header dengan nama admin + tombol keluar, area konten `max-w-6xl`. **Tidak** memakai `BottomNav`/`DesktopNav` peserta.

**Grup menu sidebar:**

| Grup | Item |
| --- | --- |
| Ringkasan | Dasbor |
| Data | Peserta · Kelas · Rekap · Ekspor |
| Konten | Modul & Kartu · Kuis · Instrumen · TTS |
| Operasional | Persetujuan · Log Aktivitas · Pengaturan |
| Akun | Profil admin · Keluar |

---

## 7. Daftar Fitur — "Admin Bisa Ngapain Saja"

Kolom **Prioritas**: **A** = Wajib MVP admin, **B** = Sebaiknya (masih dalam lingkup MVP), **C** = Fase 2 PRD.

### 7.1 Ringkasan & Pemantauan

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-01 | Melihat dasbor ringkas: total peserta, peserta menyetujui, peserta aktif 7 hari, tingkat penyelesaian tiap langkah, rata-rata pretest/posttest & selisih (n-gain). | A |
| ADM-02 | Melihat funnel penyelesaian: berapa peserta berhenti di pretest / modul N / TTS / posttest. | A |
| ADM-03 | Melihat daftar "perlu perhatian": peserta tanpa consent, peserta macet > 14 hari, kelas tanpa guru, konten berstatus placeholder. | B |
| ADM-04 | Memfilter seluruh statistik berdasarkan rentang tanggal, kelas, dan status consent. | B |

### 7.2 Data Peserta

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-05 | Mencari peserta berdasarkan `username`, `nickname`, atau kelas. | A |
| ADM-06 | Melihat tabel peserta: kode anonim, username, nickname, kelas, tanggal daftar, status consent, progres %, status 4 langkah. | A |
| ADM-07 | Membuka detail peserta: ringkasan 4 langkah, skor pretest/posttest/selisih, skor kuis per modul (percobaan pertama & terbaik), status TTS (selesai, hint terpakai, revealed). | A |
| ADM-08 | Mereset kata sandi peserta (input kata sandi baru ≥ 8 karakter, konfirmasi) tanpa email. | B |
| ADM-09 | Menghapus akun peserta atas permintaan (konfirmasi ketik ulang `username`), cascade ke seluruh data. | B |
| ADM-10 | Menandai/membatalkan catatan "sudah dihubungi" pada peserta macet (tabel `participant_notes`). | C |

### 7.3 Kelas

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-11 | Melihat daftar kelas: nama, kode kelas, guru pemilik, jumlah peserta, rata-rata progres. | A |
| ADM-12 | Membuat / mengubah kelas (nama, kode unik) dan menetapkan guru pemilik. | B |
| ADM-13 | Melihat detail kelas: daftar peserta kelas tsb + agregat (tanpa data per butir). | A |
| ADM-14 | Menghapus kelas (`users.class_id` → `null` lewat `nullOnDelete`, akun tidak terhapus). | B |
| ADM-15 | Membuat akun guru baru & menetapkannya ke kelas. | C |

### 7.4 Rekap & Analitik

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-16 | Rekap per kelas: jumlah peserta, jumlah menyelesaikan tiap langkah, rata-rata pretest, rata-rata posttest, rata-rata selisih. | A |
| ADM-17 | Rekap per modul: rata-rata skor kuis (percobaan pertama vs terbaik), jumlah peserta selesai, rata-rata kartu terbaca. | A |
| ADM-18 | Distribusi kategori self-efficacy memakai ambang penelitian `< 72,9` rendah / `>= 72,9` tinggi (KEPUTUSAN §16) — **hanya untuk admin/peneliti**, tidak pernah tampil ke peserta. | B |
| ADM-19 | Statistik TTS: tingkat penyelesaian, rata-rata hint terpakai, jumlah yang memakai "Tampilkan Jawaban". | B |
| ADM-20 | Melihat tren pendaftaran & penyelesaian per pekan. | C |

### 7.5 Ekspor

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-21 | Ekspor CSV **peserta & asesmen** (satu baris per peserta, anonim). | A |
| ADM-22 | Ekspor CSV **jawaban per butir** (format panjang: kode peserta, jenis asesmen, nomor butir, nilai) untuk analisis statistik. | B |
| ADM-23 | Ekspor CSV **kuis per modul** (kode peserta, modul, percobaan ke-, skor, total soal). | B |
| ADM-24 | Ekspor CSV **TTS** (kode peserta, selesai, hint, revealed, waktu selesai). | B |
| ADM-25 | Ekspor CSV **rekap kelas agregat**. | B |
| ADM-26 | Setiap ekspor tercatat di `audit_logs` (siapa, kapan, jenis, jumlah baris, filter). | A |
| ADM-27 | Pratinjau 10 baris pertama + jumlah baris sebelum mengunduh. | B |

### 7.6 Konten

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-28 | Melihat daftar 5 modul + status placeholder/tinjauan + jumlah kartu & soal. | A |
| ADM-29 | Melihat & mengedit kartu materi (judul, isi, poin kunci, urutan). | B |
| ADM-30 | Melihat & mengedit soal kuis (soal, 4 opsi, kunci jawaban, penjelasan). | B |
| ADM-31 | Melihat & mengedit 23 butir instrumen self-efficacy + skala + flag `is_reverse` + `instrument_version`. | B |
| ADM-32 | Melihat & mengedit 20 kata TTS + petunjuk + posisi grid, dengan **validasi persilangan otomatis** (`CrosswordLayout`). | B |
| ADM-33 | Melihat & mengedit kartu fakta edukatif TTS. | B |
| ADM-34 | Menandai konten `[PERLU TINJAUAN]` → `disetujui` beserta nama peninjau & tanggal. | B |
| ADM-35 | Konten yang belum disetujui tidak boleh tayang ke peserta (gating `published_at`). | C |
| ADM-36 | Riwayat versi konten & rollback. | C |

### 7.7 Persetujuan, Pengaturan, Audit

| ID | Kemampuan admin | Prioritas |
| --- | --- | --- |
| ADM-37 | Melihat daftar consent: versi teks, status persetujuan orang tua, waktu; filter "belum tercatat". | A |
| ADM-38 | Mengekspor daftar consent (anonim) sebagai bukti ketercatatan. | B |
| ADM-39 | Mengubah pengaturan pembelajaran: kunci modul berurutan (ya/tidak), batas hint TTS, versi instrumen aktif. | B |
| ADM-40 | Melihat audit log (filter aktor, aksi, tanggal) — read-only, tanpa tombol hapus. | A |
| ADM-41 | Mencetak/mengunduh audit log untuk keperluan audit eksternal. | C |

---

## 8. Spesifikasi Halaman

Format tiap halaman: **rute → controller → komponen**, isi, aksi, aturan, kriteria penerimaan.

### 8.1 Dasbor

- **Rute:** `GET /admin` → `Admin\DashboardController@index` → `Pages/Admin/Dashboard.vue`
- **Data:** kartu angka (total peserta, sudah consent, sedang berjalan, selesai penuh), `ProgressFunnel` 4 langkah, tabel rekap 5 modul, grafik batang tren 14 hari terakhir.
- **Aturan:** semua angka **dihitung agregat** (satu query per metrik, tanpa N+1). Peserta tanpa consent tetap dihitung di "total" tetapi tidak masuk penyebut funnel.
- **Kriteria penerimaan:** angka dasbor sama dengan hasil ekspor CSV pada filter yang sama (diuji Pest); halaman dimuat < 1,5 dtk pada 1.000 baris peserta.

### 8.2 Daftar Peserta

- **Rute:** `GET /admin/peserta` → `Admin\ParticipantController@index` → `Pages/Admin/Participants/Index.vue`
- **Kolom:** kode (`P-0001`), username, nickname, kelas, tanggal daftar, consent (lencana), progres %, 4 ikon status langkah.
- **Aksi baris:** buka detail, reset kata sandi, hapus akun.
- **Aturan:** query `User::where('role','peserta')`; pencarian memakai `LIKE` pada `username`/`nickname`; pagination 25; sort default `created_at desc`.
- **Kriteria penerimaan:** guru yang membuka rute ini menerima 403; pencarian `nadia` menemukan satu baris; pagination tidak kehilangan filter.

### 8.3 Detail Peserta

- **Rute:** `GET /admin/peserta/{user}` → `Admin\ParticipantController@show`
- **Data:** ringkasan `JourneyService::forUser()` (dipakai ulang, tanpa menulis ulang logika kunci), tabel skor pretest/posttest/selisih, tabel 5 modul (status, kartu terbaca, skor percobaan pertama & terbaik), status TTS (hint, revealed, waktu).
- **Aksi:** reset kata sandi (dialog), hapus akun (dialog konfirmasi).
- **Aturan:** menolak (404) bila `user->role !== 'peserta'`. Tidak ada tombol "edit progres".
- **Kriteria penerimaan:** data identik dengan `/hasil` milik peserta; aksi reset mengubah hash kata sandi dan menulis audit log; penghapusan mengosongkan 8 tabel terkait (diuji `assertDatabaseMissing`).

### 8.4 Kelas

- **Rute:** `GET /admin/kelas`, `POST /admin/kelas`, `PATCH /admin/kelas/{class}`, `DELETE /admin/kelas/{class}`
- **Aturan:** `class_code` unik (validasi `unique:classes,class_code`) dan dinormalisasi ke huruf besar; `teacher_id` wajib menunjuk user ber-peran `guru`.
- **Kriteria penerimaan:** menghapus kelas tidak menghapus akun (`users.class_id` menjadi `NULL`); kode duplikat ditolak dengan pesan berbahasa Indonesia.

### 8.5 Rekap & Statistik

- **Rute:** `GET /admin/rekap` → `Admin\ReportController@index`
- **Isi:** tab **Per Kelas** dan **Per Modul**; filter rentang tanggal & kelas; tombol "Unduh CSV" yang memanggil generator yang sama dengan §8.6.
- **Rumus yang **wajib** sama dengan kode:** rata-rata = `AVG(assessments.average_score)` hanya untuk `status='submitted'`; selisih = `posttest - pretest` per peserta; skor percobaan pertama diambil dari `quiz_attempts` dengan `attempted_at` paling awal (bukan `MIN(score)`).
- **Kriteria penerimaan:** diuji dengan fixture 3 peserta (satu tanpa posttest) — rata-rata mengabaikan yang belum submit, bukan menghitung 0.

### 8.6 Ekspor

- **Rute:** `GET /admin/ekspor` (halaman pilihan) + `GET /admin/ekspor/{jenis}` (unduh) dengan `jenis ∈ {peserta, butir, kuis, tts, rekap-kelas}`.
- **Skema kolom CSV peserta & asesmen (ADM-21):**

```text
kode_peserta,kelas,consent_tercatat,consent_versi_teks,parental_status,
pretest_total,pretest_rata,pretest_waktu,
posttest_total,posttest_rata,posttest_waktu,
selisih_total,modul_selesai,tts_selesai,dibuat_pada
```

- **Skema kolom CSV butir (ADM-22):** `kode_peserta,jenis_asesmen,nomor_butir,nilai`
- **Aturan:** nama file `sehati-{jenis}-{Ymd-His}.csv`; UTF-8 + BOM agar rapi di Excel; tidak ada kolom identitas apa pun; `audit_logs` ditulis **sebelum** stream dikirim; filter tanggal/kelas ikut tercatat.
- **Kriteria penerimaan:** tes mem-parsing CSV hasil unduhan dan memastikan **tidak ada** nilai `username`/`nickname`/nama kelas apa pun; baris yang tidak punya posttest menghasilkan kolom kosong, bukan error.

### 8.7 Konten — Modul, Kuis, Instrumen, TTS

- **Rute:** `GET /admin/konten/modul`, `.../modul/{module}`, `.../kuis`, `.../instrumen`, `.../tts`
- **Fase A = read-only** dengan lencana `[PLACEHOLDER]`/`[PERLU TINJAUAN]`; **Fase B = CRUD**.
- **Aturan pengeditan (Fase B):**

  - Kartu: `module_cards.card_number` unik per modul, minimal 3 maksimal 6 (PRD M-02).
  - Kuis: 3–5 soal per modul (PRD M-04); `correct_index` wajib menunjuk opsi yang ada; `explanation` tidak boleh kosong.
  - Instrumen: mengubah butir **wajib** menaikkan `instrument_version` (mis. `lismidiati-2022-v2`) karena skor historis tidak boleh tercampur; butir yang sudah dijawab peserta **tidak boleh dihapus**, hanya dinonaktifkan.
  - TTS: setiap edit `row`/`col`/`answer` divalidasi `CrosswordLayout` (tidak boleh tumpang tindih atau huruf persilangan bentrok). Edit ditolak dengan pesan spesifik bila tidak valid.
- **Kriteria penerimaan:** menyimpan kata TTS dengan persilangan bentrok menghasilkan 422 dan pesan "Huruf persilangan tidak cocok pada baris X kolom Y"; mengubah butir instrumen menaikkan versi dan tidak mengubah skor asesmen lama.

### 8.8 Persetujuan

- **Rute:** `GET /admin/persetujuan` → `Admin\ConsentController@index`
- **Isi:** tabel `consents` + filter status parental; jumlah per `text_version` (untuk melihat peserta yang menyetujui versi teks lama).
- **Aturan:** read-only. Tidak ada aksi "tandai sudah consent" — bukti consent tidak boleh direkayasa admin.

### 8.9 Pengaturan

- **Rute:** `GET/PUT /admin/pengaturan` → `Admin\SettingController`
- **Isi (Fase B):** `modules_sequential` (bool, default `true` — dipakai `JourneyService`), `tts_hint_limit` (int, default 3 — memindahkan `config('sehati.tts_hint_limit')` ke DB), `instrument_version_aktif` (read-only, ditampilkan).
- **Aturan:** perubahan menulis audit log; `JourneyService` membaca setting dengan fallback ke `config` sehingga perilaku lama tidak berubah saat tabel kosong.

### 8.10 Log Aktivitas

- **Rute:** `GET /admin/log` → `Admin\AuditLogController@index`
- **Isi:** waktu, aktor (username + peran), aksi, objek, ringkasan perubahan (JSON), IP.
- **Aturan:** hanya-baca; `audit_logs` tidak punya rute hapus; retensi diatur lewat command terjadwal (`sehati:prune-audit-log --days=365`), bukan tombol UI.

---

## 9. Fitur Lintas Halaman (Berlaku di Semua Halaman Admin)

| Fitur | Ketentuan |
| --- | --- |
| Pencarian | Debounce 300 ms, state di query string (`?q=`) agar bisa di-bookmark & di-refresh. |
| Filter & sort | Juga di query string, bukan state komponen. |
| Pagination | 25 baris default, opsi 50/100; server-side. |
| Konfirmasi destruktif | Dialog wajib mengetik ulang `username` untuk hapus akun; dialog biasa untuk hapus kelas. |
| Empty state | Pesan jelas + tautan aksi, bukan tabel kosong. |
| Loading | `Skeleton` (komponen UI sudah ada) saat menunggu. |
| Flash message | Memakai `lib/flashToast.ts` yang sudah ada. |
| Format angka & tanggal | Bahasa Indonesia, `Asia/Jakarta` (`KEPUTUSAN.md` §1), angka desimal koma. |
| Aksesibilitas | Target ketuk ≥ 44 px, tabel punya `<th scope>`, dialog terkelola fokus (PRD §9). |
| Responsif | Tabel menjadi kartu bertumpuk di bawah 768 px; sidebar menjadi sheet. |
| Otorisasi | Semua rute di grup `middleware(['auth','role:admin'])`; Policy dipakai untuk objek individual. |

---

## 10. Yang **Tidak** Dilakukan Admin (Non-Goals, Ditegaskan)

- ❌ Mengubah, mengosongkan, atau "membetulkan" progres/skor peserta — data penelitian.
- ❌ Membuat jawaban asesmen atas nama peserta.
- ❌ Menambah/mengubah data pribadi peserta (nama asli, kontak, alamat, lokasi) — bertentangan dengan D-01.
- ❌ Melihat isi jawaban butir per peserta di UI (hanya agregat skor; butir tersedia lewat ekspor anonim).
- ❌ Mengaktifkan kembali akun yang sudah dihapus peserta — penghapusan bersifat final (D-06).
- ❌ Menonaktifkan aturan kunci perjalanan tanpa audit log.
- ❌ Mengakses panel admin memakai akun guru (peran terpisah).

---

## 11. Perubahan Basis Data

Tiga tabel baru + dua kolom. Semua migration **aditif**; tidak ada perubahan merusak.

### 11.1 `audit_logs` (Fase A — wajib)

```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
    $table->string('actor_username', 64)->nullable(); // snapshot, tetap ada walau akun dihapus
    $table->string('action', 64);                     // participant.delete, password.reset, export.download, content.update, setting.update
    $table->string('subject_type', 128)->nullable();
    $table->unsignedBigInteger('subject_id')->nullable();
    $table->json('context')->nullable();              // filter ekspor, field yang berubah, dsb.
    $table->string('ip_address', 45)->nullable();
    $table->timestamp('created_at')->useCurrent();
    $table->index(['action', 'created_at']);
    $table->index(['subject_type', 'subject_id']);
});
```

### 11.2 `settings` (Fase B)

```php
Schema::create('settings', function (Blueprint $table) {
    $table->string('key', 64)->primary();
    $table->text('value')->nullable();
    $table->string('type', 16)->default('string');   // string|bool|int|json
    $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
});
```

### 11.3 `content_reviews` (Fase B — dukungan ADM-34)

```php
Schema::create('content_reviews', function (Blueprint $table) {
    $table->id();
    $table->string('reviewable_type', 128);
    $table->unsignedBigInteger('reviewable_id');
    $table->string('status', 24)->default('perlu_tinjauan'); // perlu_tinjauan|disetujui|revisi
    $table->string('reviewer_name', 128)->nullable();
    $table->timestamp('reviewed_at')->nullable();
    $table->text('note')->nullable();
    $table->timestamps();
    $table->unique(['reviewable_type', 'reviewable_id']);
});
```

### 11.4 Kolom tambahan pada tabel konten (Fase C)

```php
Schema::table('modules', fn (Blueprint $t) => $t->timestamp('published_at')->nullable());
// idem untuk module_cards, quiz_questions, assessment_items, crossword_words, crossword_facts
```

### 11.5 Catatan

- `participant_notes` (ADM-10) sengaja **tidak** dimasukkan ke MVP; ditunda ke Fase C agar tidak menambah tabel yang belum dipakai.
- Tidak ada kolom denormalisasi baru pada `users`/`assessments`; semua rekap dihitung `GROUP BY` agar tidak ada data ganda yang bisa tidak sinkron (sejalan dengan PRD §11: status diturunkan, bukan disimpan).

---

## 12. Rute & Struktur Kode

### 12.1 Rute (grup baru di `routes/web.php`)

```php
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/peserta', [Admin\ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/peserta/{user}', [Admin\ParticipantController::class, 'show'])->name('participants.show');
    Route::post('/peserta/{user}/reset-kata-sandi', [Admin\ParticipantController::class, 'resetPassword'])->name('participants.password');
    Route::delete('/peserta/{user}', [Admin\ParticipantController::class, 'destroy'])->name('participants.destroy');

    Route::resource('/kelas', Admin\SchoolClassController::class)->parameters(['kelas' => 'class'])->except('show');

    Route::get('/rekap', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/ekspor', [Admin\ExportController::class, 'index'])->name('exports.index');
    Route::get('/ekspor/{jenis}', [Admin\ExportController::class, 'download'])
        ->whereIn('jenis', ['peserta', 'butir', 'kuis', 'tts', 'rekap-kelas'])
        ->middleware('throttle:admin-export')
        ->name('exports.download');

    Route::get('/persetujuan', [Admin\ConsentController::class, 'index'])->name('consents.index');
    Route::get('/log', [Admin\AuditLogController::class, 'index'])->name('logs.index');

    // Fase B
    Route::get('/konten/modul', [Admin\Content\ModuleController::class, 'index'])->name('content.modules.index');
    Route::get('/konten/modul/{module}', [Admin\Content\ModuleController::class, 'show'])->name('content.modules.show');
    Route::put('/konten/kartu/{card}', [Admin\Content\CardController::class, 'update'])->name('content.cards.update');
    Route::get('/konten/kuis', [Admin\Content\QuizController::class, 'index'])->name('content.quiz.index');
    Route::get('/konten/instrumen', [Admin\Content\InstrumentController::class, 'index'])->name('content.instruments.index');
    Route::get('/konten/tts', [Admin\Content\CrosswordController::class, 'index'])->name('content.tts.index');
    Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
});
```

### 12.2 Middleware baru

```php
// app/Http/Middleware/EnsureRole.php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $user = $request->user();
    if ($user === null || ! in_array($user->role, $roles, true)) {
        abort(403, 'Halaman ini khusus admin.');
    }
    return $next($request);
}
```

Didaftarkan di `bootstrap/app.php`: `'role' => EnsureRole::class`. Nama peran yang diizinkan ditulis eksplisit di rute.

### 12.3 Struktur folder yang ditambahkan

```text
app/
├── Http/
│   ├── Controllers/Admin/
│   │   ├── DashboardController.php
│   │   ├── ParticipantController.php
│   │   ├── SchoolClassController.php
│   │   ├── ReportController.php
│   │   ├── ExportController.php
│   │   ├── ConsentController.php
│   │   ├── AuditLogController.php
│   │   ├── SettingController.php
│   │   └── Content/{ModuleController,CardController,QuizController,InstrumentController,CrosswordController}.php
│   ├── Middleware/EnsureRole.php
│   └── Requests/Admin/{ResetParticipantPasswordRequest, StoreSchoolClassRequest, UpdateSchoolClassRequest, ExportRequest, UpdateSettingRequest}.php
├── Policies/Admin/AccessPolicy.php          // gerbang tunggal "boleh masuk panel?"
├── Services/Admin/
│   ├── AdminMetricsService.php              // agregat dasbor & rekap (query terpusat)
│   ├── ExportService.php                    // 5 generator CSV
│   └── AuditLogger.php                      // ::record(action, subject, context)
├── Models/AuditLog.php
├── Models/Setting.php
└── Models/ContentReview.php

resources/js/
├── layouts/AdminLayout.vue
├── components/admin/{AdminSidebar,StatCard,DataTable,StatusBadge,ExportCard,ConfirmDialog}.vue
├── pages/Admin/{Dashboard,Participants/Index,Participants/Show,Classes/Index,Reports/Index,Exports/Index,Consents/Index,Logs/Index,Settings/Edit}.vue
├── pages/Admin/Content/{Modules/Index,Modules/Show,Quiz/Index,Instruments/Index,Tts/Index}.vue
└── types/admin.ts

tests/Feature/Admin/
├── AdminAccessTest.php        // 403 untuk peserta & guru pada semua rute
├── DashboardMetricsTest.php
├── ParticipantManagementTest.php
├── ExportAnonymizationTest.php
├── SchoolClassManagementTest.php
├── AuditLogTest.php
├── ContentReviewTest.php
└── SettingsTest.php
```

### 12.4 Titik sentuh pada kode yang sudah ada

| Berkas | Perubahan |
| --- | --- |
| `routes/web.php` | Tambah grup `/admin`. |
| `bootstrap/app.php` | Daftarkan alias `role`. |
| `BerandaController` | Non-peserta diarahkan ke `admin.dashboard` (guru tetap `RolePlaceholder` sampai dasbor guru dibangun). |
| `HandleInertiaRequests` | Tambah shared prop `admin: { nav: [...], pendingReviews: int }` **hanya** untuk `role === 'admin'`; `journey` tetap `null`. |
| `JourneyService` | Baca `Setting::modules_sequential` (fallback `true`) pada Fase B; perilaku default tidak berubah. |
| `TtsController` | Ganti `config('sehati.tts_hint_limit')` menjadi pembacaan setting ber-fallback (Fase B). |
| `ContentSeeder` | Tetap dipakai; panel admin menambah, bukan mengganti. |

---

## 13. Keamanan & Privasi

1. **Otorisasi berlapis:** middleware `role:admin` (gerbang) + Policy (objek) + Form Request (validasi). Tidak ada `Gate::before` yang meloloskan admin secara global.
2. **Tidak ada kebocoran lintas peran:** tes wajib memastikan peserta & guru menerima 403 pada **seluruh** rute `/admin/*` (dijalankan sebagai data provider agar rute baru otomatis teruji — lihat §14).
3. **Anonimisasi teruji, bukan diasumsikan:** tes export membaca CSV hasil dan gagal bila menemukan `username`, `nickname`, nama kelas, atau `class_code`.
4. **Audit yang tidak bisa dihapus admin:** rute hapus tidak ada; penghapusan hanya lewat command terjadwal.
5. **Rate limit:** `admin-export` (mis. 10 ekspor/menit) dan `admin-password-reset` (10/menit) untuk mencegah penyalahgunaan bila sesi admin dibajak.
6. **Password reset tanpa bocor:** kata sandi baru tidak pernah dikirim balik ke klien, tidak dicatat di audit log (hanya "aksi + subjek"), dan memakai `Hash` seperti registrasi.
7. **HTTPS & session:** mengikuti konfigurasi Laravel yang ada (D-04); panel admin tidak menambah cookie baru.
8. **Kepatuhan:** panel admin **tidak** memperluas kategori data yang dikumpulkan. Karena data anak & kesehatan termasuk sensitif (UU PDP, PRD §9), penambahan audit log tetap memuat hanya `username`, bukan identitas asli.

---

## 14. Rencana Pengujian

### Pest (backend)

| Berkas uji | Yang dijamin |
| --- | --- |
| `AdminAccessTest` | Data provider seluruh rute `/admin/*`: tamu → redirect login, peserta → 403, guru → 403, admin → 200. |
| `DashboardMetricsTest` | Angka agregat cocok dengan fixture yang dihitung manual; peserta tanpa posttest tidak menurunkan rata-rata secara salah. |
| `ParticipantManagementTest` | Detail menampilkan skor yang sama dengan `/hasil` peserta; reset kata sandi mengubah hash; hapus akun membersihkan 8 tabel; admin tidak bisa menghapus sesama admin. |
| `ExportAnonymizationTest` | CSV tidak memuat identitas; header sesuai skema; ekspor tercatat di audit log; filter tanggal terhormat. |
| `SchoolClassManagementTest` | Kode unik, penghapusan kelas tidak menghapus akun, guru pemilik wajib ber-peran guru. |
| `AuditLogTest` | Setiap aksi mutasi menulis satu baris; tidak ada rute hapus. |
| `ContentReviewTest` | Edit TTS dengan persilangan bentrok → 422; ubah butir instrumen → versi naik; hapus soal kuis = 422 bila kurang dari 3. |
| `SettingsTest` | Mengubah `modules_sequential` mengubah keluaran `JourneyService`; nilai kosong = perilaku lama. |

### Vitest (frontend)

| Berkas uji | Yang dijamin |
| --- | --- |
| `adminDashboard.test.ts` | Kartu statistik merender nilai 0 tanpa pecah; funnel menampilkan label yang benar. |
| `adminTables.test.ts` | Filter & sort menulis query string; empty state tampil saat 0 baris; tabel jadi kartu di bawah 768 px. |
| `adminConfirm.test.ts` | Tombol hapus nonaktif sampai `username` diketik persis. |

### Uji manual wajib sebelum rilis

- Login sebagai `admin` dari `LocalDevSeeder`, telusuri seluruh menu, cek tiap angka terhadap query SQL manual.
- Login sebagai `guru` dan `nadia`, pastikan tidak ada tautan/akses ke `/admin`.
- Unduh kelima CSV, buka di Excel & LibreOffice (uji BOM UTF-8).
- Uji lebar 360 px, 768 px, 1280 px (PRD §15).

---

## 15. Tahapan & Estimasi

Asumsi satu pengembang, tanpa menunggu keputusan pihak ketiga.

| Tahap | Pekerjaan | Estimasi |
| --- | --- | --- |
| **A. Fondasi** | `EnsureRole`, `AdminLayout` + sidebar, `AuditLog` model/migration/logger, shared prop admin, redirect non-peserta | 1,5 hari |
| **B. Data & Analitik** | Dasbor, daftar & detail peserta, kelas, rekap, 5 generator CSV + halaman ekspor, tes anonimisasi | 4–5 hari |
| **C. Operasional** | Persetujuan, log aktivitas, reset kata sandi UI, hapus akun, throttle | 1,5–2 hari |
| **D. Konten read-only** | 5 halaman konten + lencana status tinjauan | 1,5–2 hari |
| **E. Penyempurnaan** | Responsif mobile, empty/loading state, aksesibilitas, uji manual | 1–1,5 hari |
| **Total Fase A–E (MVP admin)** | | **± 10–12 hari kerja** |
| **F. Konten CRUD + `content_reviews`** | Edit kartu/kuis/instrumen/TTS, validasi grid, kenaikan versi instrumen, status tinjauan | 5–7 hari |
| **G. Pengaturan + gate rilis konten** | `settings`, kunci modul, `published_at` | 2–3 hari |
| **H. Dasbor guru & manajemen akun guru** | Reuse `AdminMetricsService` dengan cakupan kelas | 3–4 hari |
| **Fase 2 PRD (C)** | Versi & rollback konten, catatan peserta, unduh audit log, backup terjadwal | menyusul |

**Urutan yang disarankan:** B → C → E rilis sebagai "panel admin v1" (nilai penelitian langsung terpakai), lalu F → G.

**Risiko jadwal:** keputusan #1 (Inertia vs Filament) dan #2 (definisi kode anonim) memblokir tahap A. Keduanya harus diputuskan sebelum baris kode pertama.

---

## 16. Keputusan yang Menunggu Konfirmasi

| # | Pertanyaan | Opsi | Rekomendasi |
| --- | --- | --- | --- |
| 1 | Bangun panel admin di Inertia/Vue yang ada, atau pasang **Filament** (disebut PRD §13/§16)? | (a) Inertia native, (b) Filament | **(a)** — konsistensi tema, tidak menambah dependensi PHP baru, panel admin kecil (± 16 halaman), dan Policy yang ada langsung dipakai. Filament menambah ~1 bulan kurva & duplikasi styling. |
| 2 | Format kode anonim peserta? | `P-0001` berurutan / UUID acak | **`P-0001`** — stabil untuk analisis longitudinal, tidak membocorkan identitas, mudah dicocokkan antar-file ekspor. |
| 3 | Apakah perlu **super admin** (kelola akun admin/guru)? | (a) tidak dulu, (b) ya | **(b) di Fase C**, dibuat lewat command Artisan dulu agar tidak ada UI yang bisa mengunci semua orang. |
| 4 | Boleh admin melihat **jawaban per butir** di UI? | (a) tidak, (b) ya | **(a) tidak** — cukup lewat ekspor anonim (§8.6). |
| 5 | Ekspor butir asesmen masuk MVP (ADM-22)? Memotong waktu ±0,5 hari. | — | **Ya**, karena inti nilai penelitian (analisis self-efficacy per butir). |
| 6 | Apakah ekspor perlu opsi menyertakan `username` untuk verifikasi lapangan? | (a) tidak pernah, (b) opsional + audit | **(a) tidak pernah.** Bila sekolah butuh mencocokkan nama, dicocokkan manual lewat `/admin/peserta` di layar, tanpa file. |
| 7 | Batas retensi `audit_logs`? | 1 tahun / 3 tahun | **3 tahun** untuk mendukung kebutuhan etik penelitian, dipangkas lewat command terjadwal. |
| 8 | Apakah guru boleh memakai halaman admin (dengan cakupan kelas) atau menunggu dasbor guru terpisah? | (a) reuse dengan policy, (b) terpisah | **(b) terpisah** — PRD D-03 membedakan bentuk data guru (agregat) vs admin (ekspor). Reuse berisiko kebocoran. |

---

## 17. Definition of Done — Panel Admin v1

- [ ] Seluruh rute `/admin/*` mengembalikan 403 untuk peserta dan guru; teruji lewat data provider.
- [ ] Non-peserta yang login diarahkan ke `/admin` (admin) atau `RolePlaceholder` (guru).
- [ ] Dasbor, Peserta, Kelas, Rekap, Ekspor berfungsi penuh dengan data seeder lokal.
- [ ] Kelima ekspor CSV terbukti tidak memuat identitas dan tercatat di `audit_logs`.
- [ ] Reset kata sandi & hapus akun berjalan dari UI dan tercatat.
- [ ] Konten tampil read-only dengan lencana placeholder/tinjauan yang benar.
- [ ] Tidak ada regresi pada 13 tes fitur peserta yang sudah ada (`composer test` hijau).
- [ ] `composer lint:check` & `npm run types:check` hijau.
- [ ] Tampilan tidak pecah di 360 px, 768 px, 1280 px.
- [ ] Entri keputusan §16 #1–#8 dicatat di `docs/KEPUTUSAN.md` setelah disetujui.

---

## 18. Ringkasan Satu Halaman

> **Admin bisa:** memantau agregat dan funnel belajar, mencari & memeriksa satu peserta, mengelola kelas, melihat rekap per kelas/modul, mengunduh lima jenis CSV **anonim**, mereset kata sandi, menghapus akun atas permintaan, meninjau consent, melihat dan (Fase B) mengedit konten modul/kuis/instrumen/TTS dengan status tinjauan, mengubah pengaturan pembelajaran, dan membaca audit log.
>
> **Admin tidak bisa:** mengubah progres/skor peserta, melihat jawaban butir di layar, menambah data pribadi, atau menghapus jejak audit.
>
> **Dibangun dengan:** grup rute `/admin` + middleware `role:admin`, `AdminLayout` sidebar, `AdminMetricsService` + `ExportService` + `AuditLogger`, tiga tabel baru (`audit_logs`, `settings`, `content_reviews`), ± 16 halaman, ± 10–12 hari untuk v1.
