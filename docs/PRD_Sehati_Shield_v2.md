# PRD: SEHATI, Aplikasi Belajar "Pencegahan Kanker Serviks untuk Remaja"

Versi 2.1 · Status: Draft · Teknologi: Laravel + Inertia + Vue 3 + MySQL

> **Perubahan dari v1.0:** produk berubah dari situs permainan statis menjadi **aplikasi belajar bertahap dengan akun**. Alurnya: pretest self-efficacy, 5 modul belajar, teka-teki silang (TTS), posttest self-efficacy, lalu halaman hasil. Permainan lain (Sambung & Susun Huruf dan Tebak Kata Rahasia) dipindah menjadi mode tambahan pada Fase 2. Daftar perubahan lengkap ada di bagian 18. **Versi 2.1:** tumpukan teknologi diputuskan Laravel + Inertia + Vue 3 + MySQL, proyek dimulai dari awal (bagian 13).

## 1. Ringkasan Produk

SEHATI adalah aplikasi web mobile-first yang menambah pengetahuan dan keyakinan diri (self-efficacy) remaja tentang **pencegahan kanker serviks**, termasuk HPV, vaksinasi, skrining, dan pola hidup sehat. Setiap pengguna memiliki akun dan menempuh "Perjalanan Belajar" berurutan:

1. **Pretest self-efficacy** (mengukur keyakinan awal).
2. **Belajar 5 modul**, masing-masing diakhiri kuis singkat.
3. **Crossword puzzle (TTS)** sebagai penguatan materi.
4. **Posttest self-efficacy** (mengukur keyakinan setelah belajar).

Tiap langkah terkunci sampai langkah sebelumnya selesai. Tab **Hasil** menampilkan perbandingan pretest dan posttest serta capaian belajar.

## 2. Latar Belakang dan Masalah

- Materi kesehatan reproduksi sering dianggap membosankan atau tabu oleh remaja; belajar bertahap dengan permainan lebih menarik.
- Poster TTS fisik hanya bisa dimainkan di tempat dan tidak memberi umpan balik atau data hasil belajar.
- Pemberi tugas ingin mengetahui apakah belajar lewat aplikasi menambah self-efficacy remaja, sehingga dibutuhkan pengukuran sebelum dan sesudah, yang berarti data harus tersimpan per pengguna.
- Poster asli memiliki masalah konten yang harus diperbaiki sebelum didigitalkan:
  - Sebagian petunjuk membahas HIV, padahal temanya kanker serviks.
  - Nomor 6 muncul dua kali pada petunjuk mendatar.
  - Beberapa kata di grid tampak salah ketik ("HIGIENI" seharusnya "HIGIENIS", "EGAH" kemungkinan "CEGAH", dan huruf pada kolom nomor 1 tampak tidak terbaca jelas).
  - Petunjuk dan jawaban perlu diselaraskan agar setiap kata punya satu petunjuk yang tepat.

## 3. Tujuan dan Indikator Keberhasilan

| Tujuan | Indikator |
| --- | --- |
| Pengetahuan bertambah | Skor kuis modul tercatat; pengguna menyelesaikan 5 modul dan TTS |
| Self-efficacy terukur | Setiap pengguna yang menyelesaikan alur memiliki skor pretest dan posttest yang bisa dibandingkan |
| Alur selesai | Persentase pengguna yang mencapai posttest (diukur lewat data progres) |
| Mudah dipakai | Pengguna baru dapat mendaftar dan memulai pretest dalam kurang dari 2 menit |
| Nyaman di ponsel | Seluruh fitur berfungsi di layar 360 px ke atas |
| Data aman | Tidak ada data pribadi berlebih; akses data dibatasi per pengguna; persetujuan tercatat |
| Konten akurat | Seluruh modul, kuis, soal TTS, dan butir instrumen ditinjau pihak yang berwenang |

## 4. Target Pengguna dan Peran

- **Peserta (utama):** remaja usia 12 sampai 18 tahun (siswa SMP dan SMA).
- **Guru / fasilitator (sekunder):** melihat rekap hasil kelasnya dan mengunduhnya. Tidak melihat jawaban pribadi per butir kecuali diputuskan lain (lihat pertanyaan terbuka).
- **Admin / peneliti:** mengelola konten dan mengekspor data teranonimkan untuk analisis.

## 5. Ruang Lingkup

### Termasuk (MVP)

- Registrasi, login, logout, dan sesi pengguna.
- Persetujuan penggunaan data (dan persetujuan orang tua/wali untuk pengguna di bawah 18 tahun) saat pendaftaran.
- Halaman Beranda dengan sapaan, progress bar, dan "Perjalanan Belajarmu" (4 langkah berurutan dengan status terkunci).
- Pretest dan posttest self-efficacy, masing-masing dikerjakan satu kali.
- 5 modul belajar, tiap modul berisi materi bertahap dan kuis.
- Teka-teki silang (TTS) bertema kanker serviks.
- Tab Hasil: skor pretest, posttest, selisih, skor kuis tiap modul, dan status TTS.
- Navigasi tab bawah: **Beranda, Belajar, TTS, Hasil**.
- Penyimpanan progres dan jawaban di server, dengan simpan otomatis.
- Rekap sederhana untuk guru/admin (ekspor CSV).

### Fase 2 (setelah MVP)

- Mode tambahan di tab TTS: Sambung & Susun Huruf dan Tebak Kata Rahasia (spesifikasi di bagian 8.5).
- Dasbor guru yang lebih lengkap, banyak level TTS, lencana, dan panel admin untuk menambah konten.
- Pengingat dan notifikasi.

### Di luar lingkup

- Diagnosis, konsultasi medis, atau saran pengobatan pribadi.
- Fitur sosial (komentar, obrolan, papan peringkat publik).
- Aplikasi native; produk tetap berupa web yang bisa dipasang ke layar utama (PWA) bila waktu memungkinkan.

## 6. Alur Perjalanan Belajar

```mermaid
flowchart LR
    A[Daftar / Login] --> B[Pretest self-efficacy]
    B --> C[Modul 1 sampai 5<br/>dengan kuis]
    C --> D[Crossword puzzle]
    D --> E[Posttest self-efficacy]
    E --> F[Hasil lengkap]
```

### Aturan kunci

| Langkah | Terbuka jika | Dianggap selesai jika |
| --- | --- | --- |
| 1. Pretest | Akun aktif dan persetujuan tercatat | Semua butir terjawab dan dikirim |
| 2. Belajar 5 modul | Pretest selesai | Kelima modul selesai (materi dibaca dan kuis tiap modul dikirim) |
| 3. Crossword puzzle | Langkah 2 selesai | Semua kata TTS terisi benar |
| 4. Posttest | Langkah 3 selesai | Semua butir terjawab dan dikirim |

- Di dalam langkah 2, modul dibuka berurutan (modul N+1 setelah modul N selesai). Keputusan ini dapat dilonggarkan lewat pengaturan.
- Kuis modul **tidak** memiliki nilai kelulusan yang mengunci; pengguna cukup menyelesaikannya, dan boleh mengulang kuis (skor percobaan pertama dan terbaik sama-sama disimpan).
- Pretest dan posttest hanya dapat dikirim sekali. Jawaban yang belum dikirim tersimpan otomatis sehingga bisa dilanjutkan.
- Aturan kunci **harus ditegakkan di server**, bukan hanya di tampilan, agar posttest tidak bisa dikirim sebelum TTS selesai.
- Langkah yang sudah selesai tetap bisa dibuka kembali (modul dan TTS) tanpa mengubah status.

## 7. User Stories

1. Sebagai peserta, saya ingin mendaftar dengan nama panggilan dan kata sandi agar progres saya tersimpan.
2. Sebagai peserta, saya ingin melihat langkah mana yang sudah selesai, sedang berjalan, atau terkunci agar tahu apa yang harus dilakukan berikutnya.
3. Sebagai peserta, saya ingin mengisi pretest dan posttest dengan mudah di ponsel tanpa takut kehilangan jawaban.
4. Sebagai peserta, saya ingin membaca modul pendek dan mengerjakan kuis agar saya paham materinya.
5. Sebagai peserta, saya ingin bermain TTS untuk mengulang materi dengan cara menyenangkan.
6. Sebagai peserta, saya ingin melihat perbandingan pretest dan posttest saya di tab Hasil.
7. Sebagai peserta, saya ingin bisa menghapus akun dan data saya.
8. Sebagai guru, saya ingin melihat rekap kelas (jumlah yang selesai, rata-rata pretest dan posttest) tanpa membuka data pribadi tiap siswa.
9. Sebagai peneliti, saya ingin mengekspor data teranonimkan untuk dianalisis.

## 8. Kebutuhan Fungsional

### 8.1 Akun dan Persetujuan

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| A-01 | Registrasi dengan nama panggilan dan kata sandi; sistem menambahkan akhiran unik (contoh: "Nadia048"). Email dan nama asli **tidak wajib** | Wajib |
| A-02 | Login dan logout; sesi bertahan saat halaman dimuat ulang | Wajib |
| A-03 | Layar persetujuan sebelum pretest: tujuan data, data yang dikumpulkan, siapa yang bisa melihat, dan hak menghapus. Pengguna di bawah 18 tahun memerlukan persetujuan orang tua/wali (mekanisme dipilih di bagian 17) | Wajib |
| A-04 | Bukti persetujuan (versi teks dan waktu) tersimpan di server | Wajib |
| A-05 | Pengguna dapat menghapus akun beserta datanya dari halaman profil | Wajib |
| A-06 | Kode kelas opsional saat mendaftar agar guru dapat melihat rekap kelas | Sebaiknya |
| A-07 | Pemulihan kata sandi (tanpa email: lewat guru/admin) | Sebaiknya |

### 8.2 Navigasi dan Beranda

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| N-01 | Navigasi tab bawah dengan empat tab: Beranda, Belajar, TTS, Hasil; tab aktif ditandai jelas | Wajib |
| N-02 | Beranda menampilkan sapaan nama pengguna, tagline, dan progress bar keseluruhan | Wajib |
| N-03 | Kartu "Perjalanan Belajarmu" menampilkan 4 langkah dengan status Selesai, Berjalan, atau Terkunci; mengetuk langkah terkunci menampilkan alasan singkat | Wajib |
| N-04 | Route guard: halaman yang belum terbuka tidak dapat diakses lewat URL langsung | Wajib |
| N-05 | Tab TTS dan Hasil menampilkan keadaan terkunci yang ramah bila belum waktunya | Wajib |

### 8.3 Pretest dan Posttest Self-Efficacy

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| P-01 | Butir pernyataan skala Likert, satu butir per layar atau beberapa butir per halaman, dengan indikator kemajuan | Wajib |
| P-02 | Pretest dan posttest memakai **butir yang sama** agar dapat dibandingkan | Wajib |
| P-03 | Jawaban tersimpan otomatis per butir; pengguna dapat melanjutkan jika terputus | Wajib |
| P-04 | Tombol Kirim aktif hanya jika semua butir terjawab; setelah dikirim tidak dapat diubah | Wajib |
| P-05 | Skor dihitung otomatis (total dan rata-rata, sesuai aturan instrumen) dan disimpan | Wajib |
| P-06 | Posttest hanya dapat dibuka setelah TTS selesai (ditegakkan di server) | Wajib |
| P-07 | Layar penutup setelah pretest/posttest bersifat netral; tidak menghakimi skor | Wajib |

> **Instrumen belum ada.** Butir dan skala self-efficacy harus berasal dari instrumen yang valid dan reliabel (dari pemberi tugas atau literatur yang disetujui), bukan dibuat sendiri. Asumsi sementara: skala 1 sampai 5 (Sangat tidak yakin sampai Sangat yakin), sekitar 8 sampai 12 butir yang mencakup keyakinan mencari informasi, berbicara dengan orang tua atau tenaga kesehatan, melakukan vaksinasi dan skrining, serta menerapkan pola hidup sehat. Cakupan ini hanya ilustrasi sampai instrumen diterima.

### 8.4 Modul Belajar

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| M-01 | Tab Belajar menampilkan daftar 5 modul dengan status, durasi baca, dan skor kuis | Wajib |
| M-02 | Satu modul terdiri dari 3 sampai 6 kartu materi pendek (teks, ilustrasi sederhana, poin kunci) dan satu kuis | Wajib |
| M-03 | Pembaca dapat maju dan mundur antar kartu; posisi terakhir tersimpan | Wajib |
| M-04 | Kuis 3 sampai 5 soal pilihan ganda per modul; setiap soal memiliki penjelasan jawaban | Wajib |
| M-05 | Skor dan jawaban kuis tersimpan; kuis boleh diulang | Wajib |
| M-06 | Modul dianggap selesai setelah semua kartu dilihat dan kuis dikirim | Wajib |
| M-07 | Modul berikutnya terbuka setelah modul sebelumnya selesai | Wajib |
| M-08 | Seluruh konten modul ditinjau pihak yang berwenang sebelum rilis | Wajib |

Usulan tema 5 modul (final ditentukan bersama peninjau konten):

| Modul | Tema |
| --- | --- |
| 1 | Mengenal serviks dan kanker serviks |
| 2 | HPV: apa itu dan bagaimana penularannya |
| 3 | Faktor risiko, mitos, dan fakta |
| 4 | Vaksinasi HPV |
| 5 | Skrining dan pola hidup sehat; kapan perlu ke tenaga kesehatan |

### 8.5 Crossword Puzzle (TTS)

Kebutuhan F-01 sampai F-15 dari PRD v1.0 tetap berlaku sebagai spesifikasi permainan TTS, dengan penyesuaian pada F-14 dan F-27 (progres kini disimpan di server, bukan localStorage).

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| F-01 | Sistem merender grid TTS otomatis dari data kata (baris, kolom, arah, jawaban) | Wajib |
| F-02 | Kotak non-huruf ditampilkan gelap dan tidak dapat diisi | Wajib |
| F-03 | Nomor petunjuk tampil di pojok kiri atas kotak awal kata | Wajib |
| F-04 | Pemain memilih kotak lewat klik atau ketuk; kata aktif disorot | Wajib |
| F-05 | Mengetuk kotak persimpangan mengalihkan arah (mendatar atau menurun) | Wajib |
| F-06 | Input satu huruf per kotak, otomatis kapital, kursor maju ke kotak berikutnya | Wajib |
| F-07 | Backspace menghapus dan mundur satu kotak; tombol panah memindahkan fokus | Wajib |
| F-08 | Daftar petunjuk mendatar dan menurun; memilih petunjuk menyorot kata terkait | Wajib |
| F-09 | Tombol Periksa menandai kotak benar (hijau) dan salah (merah) | Wajib |
| F-10 | Tombol Hint mengisi satu huruf yang benar pada kotak terpilih | Sebaiknya |
| F-11 | Tombol Ulangi mengosongkan papan setelah konfirmasi | Wajib |
| F-12 | Tombol Tampilkan Jawaban membuka seluruh jawaban. **Jika dipakai, TTS tidak dihitung selesai** sampai pemain mengisi sendiri semua kata, agar langkah 4 tidak terbuka tanpa usaha | Sebaiknya |
| F-13 | Jika semua kata benar, tampilkan pesan selamat, kartu penjelasan edukatif, dan tandai langkah 3 selesai di server | Wajib |
| F-14 | Isian disimpan otomatis ke server (dengan cadangan lokal sementara bila koneksi putus) | Wajib |
| F-15 | Layar pembuka TTS berisi judul, petunjuk singkat cara bermain, dan tombol Mulai | Wajib |

Mode tambahan (Fase 2, tampil sebagai kartu terpisah di tab TTS dan tidak memengaruhi kunci perjalanan):

| Mode | Cara main | Aturan inti | Menang jika |
| --- | --- | --- | --- |
| Sambung & Susun Huruf | Roda huruf acak; pemain menggeser jari atau mengklik huruf berurutan untuk membentuk kata yang mengisi kotak papan mini | Minimal 3 huruf, tiap huruf sekali per kata, tombol Acak, kata bonus menambah jatah hint | Semua kotak papan terisi |
| Tebak Kata Rahasia | Menebak kata rahasia 5 huruf dalam 6 percobaan; hijau = huruf dan posisi tepat, kuning = huruf ada tetapi posisi salah, abu-abu = tidak ada | Tebakan harus kata valid dari daftar; keyboard virtual ikut berwarna; kata dari daftar bertema kesehatan | Kata tertebak dalam 6 percobaan |

Kebutuhan terinci mode tambahan (F-16 sampai F-26 pada v1.0) dipertahankan dan dijadwalkan ulang ke Fase 2. Kartu fakta edukatif (F-26) tetap tampil setelah pemain menang di mode mana pun.

### 8.6 Hasil

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| H-01 | Sebelum posttest selesai, tab Hasil menampilkan ringkasan progres dan skor pretest | Wajib |
| H-02 | Setelah posttest selesai, tampilkan skor pretest, posttest, dan selisih dalam bentuk grafik batang sederhana serta kalimat penjelas netral | Wajib |
| H-03 | Tampilkan skor kuis tiap modul dan status TTS | Wajib |
| H-04 | Pesan penutup positif yang menyarankan bertanya kepada guru, orang tua, atau tenaga kesehatan; tanpa klaim medis | Wajib |
| H-05 | Rekap guru/admin: jumlah peserta per langkah, rata-rata pretest dan posttest per kelas, ekspor CSV tanpa nama asli | Sebaiknya |

### 8.7 Data dan Privasi

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| D-01 | Hanya data yang diperlukan yang dikumpulkan; tidak ada nama asli, alamat, kontak, atau lokasi | Wajib |
| D-02 | Pengguna hanya dapat membaca dan menulis datanya sendiri (policy Laravel dan query yang selalu dibatasi pemilik, diuji otomatis) | Wajib |
| D-03 | Guru hanya melihat data agregat kelasnya; admin/peneliti mengekspor data dengan pengenal teranonimkan | Wajib |
| D-04 | Seluruh lalu lintas memakai HTTPS; kata sandi tidak pernah disimpan sebagai teks biasa | Wajib |
| D-05 | Tanpa pelacak pihak ketiga, iklan, atau analitik yang mengirim data individu | Wajib |
| D-06 | Penghapusan akun menghapus data pengguna dalam jangka waktu yang ditetapkan dan tercatat di kebijakan privasi | Wajib |
| D-07 | Kebijakan privasi dalam bahasa yang mudah dipahami remaja tersedia di aplikasi | Wajib |
| D-08 | Pencadangan basis data berkala dan pembatasan akses admin | Sebaiknya |

## 9. Kebutuhan Non-Fungsional

- **Responsif:** mobile-first, nyaman dari 360 px hingga desktop; pada desktop konten dibatasi lebar nyaman dan navigasi bawah tetap atau berpindah ke sisi.
- **Performa:** halaman pertama dimuat kurang dari 3 detik pada 4G biasa; simpan jawaban tidak memblokir tampilan.
- **Keandalan:** simpan otomatis dengan percobaan ulang; pesan jelas saat koneksi putus; tidak ada kehilangan jawaban pretest atau posttest.
- **Aksesibilitas:** kontras warna cukup, navigasi keyboard, label ARIA, target ketuk minimal 44 px, teks tidak bergantung pada warna saja.
- **Kompatibilitas:** Chrome, Edge, Firefox, Safari terbaru, serta Chrome Android dan Safari iOS.
- **Keamanan:** autentikasi sesi bawaan Laravel (kata sandi di-hash, perlindungan CSRF), pembatasan percobaan login, validasi di sisi server, dan aturan kunci perjalanan ditegakkan di server lewat middleware dan policy.
- **Keamanan konten:** bahasa ramah remaja, sopan, dan berbasis fakta kesehatan.
- **Kepatuhan:** data kesehatan dan data anak termasuk kategori sensitif dalam hukum perlindungan data pribadi Indonesia (UU PDP). Rancangan persetujuan dan penyimpanan data **perlu ditinjau pihak yang kompeten** sebelum rilis. Jika dipakai untuk penelitian, diperlukan juga persetujuan etik dari institusi terkait.
- **Hosting:** satu aplikasi Laravel (PHP + MySQL) di VPS atau hosting yang mendukung Laravel; pilih penyedia dan lokasi server dengan mempertimbangkan ketentuan data (lihat pertanyaan terbuka). Pengembangan lokal memakai Laragon.

## 10. Konten

### 10.1 Konten TTS

Papan poster asli perlu disusun ulang. Daftar kata kandidat berikut sesuai tema dan beririsan dengan kata di poster. **Seluruh jawaban dan petunjuk wajib ditinjau sebelum dirilis.**

| Kata | Arah | Contoh petunjuk |
| --- | --- | --- |
| VIRUS | Mendatar | Mikroorganisme penyebab utama kanker serviks (HPV) |
| VAKSIN | Mendatar | Pencegahan utama infeksi HPV yang diberikan lewat suntikan |
| HIGIENIS | Mendatar | Menjaga kebersihan organ intim termasuk perilaku ini |
| CEGAH | Mendatar | Tindakan lebih baik daripada mengobati |
| NUTRISI | Mendatar | Asupan makanan bergizi yang menjaga daya tahan tubuh |
| SERVIKS | Menurun | Nama lain leher rahim, bagian yang diserang kanker |
| KANKER | Menurun | Penyakit akibat sel tumbuh tidak terkendali |

Kata tambahan yang bisa dipertimbangkan: SKRINING, SETIA, IMUNISASI, PAPSMEAR. Susunan persilangan akhir ditentukan pada tahap konten, dan setiap huruf persimpangan harus cocok pada kedua kata (divalidasi otomatis saat data dimuat).

### 10.2 Konten Modul, Kuis, dan Instrumen

- Materi 5 modul, soal kuis, dan butir pretest/posttest **belum tersedia** dan harus disediakan atau disetujui oleh pemberi tugas dan peninjau (guru atau tenaga kesehatan).
- Selama pengembangan, aplikasi dibangun dengan **konten contoh (placeholder)** yang jelas ditandai, lalu diganti konten final tanpa mengubah kode (konten berada di data, bukan di komponen).
- Seluruh kata untuk TTS dan mode tambahan diperiksa terhadap KBBI.

## 11. Model Data

Disusun untuk basis data relasional (MySQL). Nama tabel bersifat usulan; tabel `profiles` pada diagram diwujudkan sebagai tabel `users` Laravel dengan kolom tambahan (username, peran, kelas).

```mermaid
erDiagram
    CLASSES ||--o{ PROFILES : "memiliki"
    PROFILES ||--o{ CONSENTS : "menyetujui"
    PROFILES ||--o{ ASSESSMENTS : "mengerjakan"
    ASSESSMENTS ||--o{ ASSESSMENT_ANSWERS : "berisi"
    PROFILES ||--o{ MODULE_PROGRESS : "menempuh"
    MODULE_PROGRESS ||--o{ QUIZ_ATTEMPTS : "mencatat"
    PROFILES ||--o{ GAME_PROGRESS : "memainkan"
```

| Tabel | Isi utama |
| --- | --- |
| `profiles` | id pengguna, nama panggilan, kelas (opsional), peran (peserta/guru/admin), tanggal dibuat |
| `classes` | id, nama, kode kelas, guru pemilik |
| `consents` | id pengguna, versi teks persetujuan, status persetujuan orang tua/wali, waktu |
| `assessments` | id, id pengguna, jenis (`pre` atau `post`), status (`draft` atau `submitted`), skor total, skor rata-rata, waktu kirim; unik per (pengguna, jenis) |
| `assessment_answers` | id asesmen, nomor butir, nilai |
| `module_progress` | id pengguna, nomor modul (1 sampai 5), kartu terakhir dibuka, status, waktu selesai |
| `quiz_attempts` | id pengguna, nomor modul, skor, jawaban, waktu |
| `game_progress` | id pengguna, jenis permainan (`crossword`, `wordconnect`, `wordle`), isian tersimpan, status selesai, waktu |

Status perjalanan (terbuka, berjalan, terkunci) **diturunkan** dari tabel di atas, bukan disimpan terpisah, agar tidak ada ketidakselarasan.

Konten (statis, dibundel dalam kode atau tabel konten):

```js
// src/data/modules.js
export const modules = [
  {
    no: 1,
    judul: "Mengenal serviks dan kanker serviks",
    kartu: [
      { judul: "...", isi: "...", poin: ["..."] }
    ],
    kuis: [
      {
        soal: "Virus penyebab utama kanker serviks adalah ...",
        pilihan: ["HPV", "HIV", "Influenza", "Rotavirus"],
        benar: 0,
        penjelasan: "Infeksi HPV yang menetap adalah penyebab utama kanker serviks."
      }
    ]
  }
]

// src/data/assessment.js
export const skalaSelfEfficacy = {
  rentang: [1, 5],
  label: ["Sangat tidak yakin", "Tidak yakin", "Ragu-ragu", "Yakin", "Sangat yakin"],
  butir: [ /* diisi dari instrumen yang disetujui */ ]
}

// src/data/words.js  (TTS)
export const words = [
  {
    no: 1,
    arah: "mendatar",      // "mendatar" | "menurun"
    jawaban: "VIRUS",
    baris: 1,              // posisi awal (indeks mulai 0)
    kolom: 0,
    petunjuk: "Mikroorganisme penyebab utama kanker serviks (HPV)"
  }
]

export const penjelasanAkhir = [
  "HPV adalah penyebab utama kanker serviks.",
  "Vaksin HPV paling efektif diberikan sebelum seseorang aktif secara seksual.",
  "Skrining rutin membantu menemukan kelainan sejak dini."
]
```

Grid dihasilkan dari `words.js`: aplikasi menghitung ukuran papan, menandai kotak aktif, menetapkan nomor petunjuk, dan menentukan persimpangan. Data mode tambahan (Fase 2) disimpan terpisah di `modes.js` seperti pada v1.0.

## 12. Desain dan Pengalaman Pengguna

Tema visual **berubah** dari poster (hitam, pink, kuning) menjadi tema aplikasi yang lebih ringan, mengikuti contoh SEHATI.

- **Gaya:** mobile-first, latar putih lembut, kartu putih bersudut membulat dengan bayangan tipis, gradasi pink ke merah untuk header dan tombol utama, ikon sederhana.
- **Tema lewat CSS variables** (warna, radius, bayangan, tipografi) di satu berkas, sehingga palet dapat diganti tanpa menyentuh komponen.
- **Header Beranda:** sapaan nama pengguna, tagline "Remaja Sehat, Bebas Kanker Serviks, Masa Depan Cerah!", dan progress bar keseluruhan.
- **Perjalanan Belajarmu:** daftar vertikal 4 kartu; ikon centang untuk selesai, tombol Lanjut untuk langkah berjalan, ikon gembok untuk terkunci.
- **Navigasi bawah:** 4 tab (Beranda, Belajar, TTS, Hasil) dengan ikon dan label.
- **TTS:** papan tetap menggunakan kotak putih; panel petunjuk mendatar dan menurun dibedakan dengan warna yang selaras dengan tema baru dan tidak mengandalkan warna saja.
- **Nada bahasa:** hangat, tidak menghakimi, bebas istilah yang menakutkan; hasil pretest/posttest tidak disajikan sebagai nilai lulus atau gagal.
- **Elemen identitas lama** (pita "No Cervical Cancer", badge "Cegah Kanker Serviks") dapat dipertahankan sebagai ornamen kecil.

## 13. Arsitektur Teknis

Keputusan (v2.1): satu aplikasi **Laravel** yang menyajikan antarmuka **Vue 3** lewat **Inertia.js**, dengan basis data **MySQL**. Proyek dimulai dari awal; yang dipakai ulang dari proyek Vue sebelumnya hanya konten TTS (`words`), tesnya, token warna, dan catatan keputusan.

- **Backend:** Laravel versi stabil terbaru yang kompatibel dengan PHP di Laragon. Eloquent, migration, seeder, Form Request untuk validasi, Policy untuk otorisasi, dan middleware untuk aturan kunci.
- **Frontend:** Vue 3 (Composition API, `<script setup>`, TypeScript) lewat Inertia. Routing ditangani Laravel; tidak ada Vue Router. Pinia hanya dipakai bila ada state lintas halaman yang tidak cocok dengan props Inertia.
- **Autentikasi:** sesi bawaan Laravel (starter kit Vue/Fortify) yang disesuaikan: login dengan **username** + kata sandi, email tidak wajib, tanpa verifikasi email. Pemulihan kata sandi lewat guru/admin, bukan email.
- **Aturan kunci di server:** satu kelas layanan `JourneyService` menurunkan status 4 langkah dari data; middleware `EnsureConsent` dan `EnsureJourneyStep` menolak akses ke halaman dan endpoint yang belum terbuka (termasuk kirim posttest sebelum TTS selesai). Tampilan hanya mencerminkan keluaran layanan ini.
- **Isolasi data:** semua query data pengguna dibatasi pemilik; Policy diuji otomatis agar pengguna A tidak bisa membaca atau menulis data pengguna B. Guru hanya mendapat data agregat kelasnya.
- **Konten:** modul, kartu, soal kuis, butir asesmen, dan kata TTS disimpan di basis data lewat seeder (berisi placeholder sampai konten final tiba), sehingga dapat diganti tanpa mengubah kode dan siap untuk panel admin di Fase 2 (opsi: Filament).
- **Simpan otomatis:** jawaban asesmen, posisi modul, dan isian TTS dikirim ke server per perubahan (didebounce); antrean lokal kecil hanya sebagai penyangga saat koneksi putus.
- **Gaya:** CSS variables untuk seluruh warna dan token; bila starter kit membawa Tailwind, token Tailwind dipetakan ke CSS variables, tidak ada warna ditulis langsung di komponen.
- **Pengujian:** Pest/PHPUnit untuk aturan kunci, isolasi data, penghitungan skor, dan kirim ganda; Vitest untuk logika grid TTS dan komponen penting; uji manual alur lengkap di ponsel nyata.
- **Pengembangan lokal:** Laragon (PHP, MySQL, Node). Perintah artisan khusus lokal untuk mensimulasikan kemajuan pengguna uji (tidak aktif di produksi).
- **Deploy:** VPS atau hosting Laravel dengan PHP, MySQL, HTTPS, antrean/cron bila diperlukan; variabel lingkungan untuk rahasia; pencadangan basis data berkala.

```
sehati/
├── app/
│   ├── Models/               // User, Consent, Assessment, AssessmentAnswer, ModuleProgress, QuizAttempt, GameProgress, ...
│   ├── Services/JourneyService.php
│   ├── Http/Controllers/     // Beranda, Assessment, Module, Tts, Hasil
│   ├── Http/Middleware/      // EnsureConsent, EnsureJourneyStep
│   ├── Http/Requests/
│   └── Policies/
├── database/
│   ├── migrations/
│   └── seeders/              // konten placeholder: modul, kuis, butir, kata TTS
├── resources/
│   ├── css/theme.css         // CSS variables tema
│   └── js/
│       ├── Pages/            // Auth/, Beranda, Belajar/, Assessment, Tts, Hasil
│       ├── Components/       // BottomNav, JourneyCard, ProgressBar, LikertItem, QuizCard, Board, Cell, ClueList, ...
│       ├── Layouts/AppLayout.vue
│       └── composables/      // useCrossword, ...
├── routes/web.php
└── tests/                    // Pest (Feature, Unit) + Vitest untuk frontend
```

Rute utama (server): `/masuk`, `/daftar`, `/persetujuan`, `/beranda`, `/belajar`, `/belajar/{no}`, `/pretest`, `/tts`, `/posttest`, `/hasil`, plus endpoint simpan otomatis di bawah masing-masing.

## 14. Alur Teknis Ringkas

```mermaid
sequenceDiagram
    participant P as Peserta
    participant A as Aplikasi (Vue)
    participant S as Backend
    P->>A: Buka /posttest
    A->>S: Cek status perjalanan
    S-->>A: TTS selesai? ya/tidak
    alt TTS belum selesai
        A-->>P: Tampilkan "Selesaikan TTS dulu"
    else TTS selesai
        A-->>P: Tampilkan butir posttest
        P->>A: Jawab butir (simpan otomatis)
        A->>S: Simpan jawaban draft
        P->>A: Kirim
        A->>S: Kirim posttest
        S-->>A: Skor tersimpan, status selesai
        A-->>P: Buka tab Hasil
    end
```

## 15. Kriteria Penerimaan

- Pengguna baru dapat mendaftar, menyetujui, dan memulai pretest; pengguna lama dapat login dan melanjutkan dari langkah terakhir pada perangkat berbeda.
- Hanya langkah yang sudah terbuka yang dapat diakses, termasuk lewat URL langsung; percobaan mengirim posttest sebelum TTS selesai ditolak oleh server.
- Pretest dan posttest tidak dapat dikirim dua kali; jawaban draft tetap ada setelah muat ulang.
- Skor pretest dan posttest dihitung sesuai aturan instrumen dan tampil benar di tab Hasil.
- Kelima modul dan kuisnya dapat diselesaikan berurutan; skor kuis tersimpan.
- Grid TTS tampil sesuai data tanpa kotak bertumpuk atau huruf persimpangan yang bertentangan; pesan selesai hanya muncul saat semua kata benar tanpa memakai Tampilkan Jawaban.
- Pengguna A tidak dapat membaca data pengguna B (diuji langsung terhadap basis data).
- Penghapusan akun menghapus data pengguna.
- Tampilan tidak pecah pada lebar 360 px, 768 px, dan 1280 px.
- Seluruh konten telah ditinjau pihak yang berwenang sebelum rilis.

## 16. Rencana Pengerjaan

Perkiraan kasar untuk satu pengembang; belum termasuk waktu menunggu konten dan persetujuan.

| Tahap | Pekerjaan | Perkiraan |
| --- | --- | --- |
| 1 | Finalisasi konten: instrumen self-efficacy, materi dan kuis modul, soal dan grid TTS; keputusan persetujuan dan privasi | 1 sampai 2 minggu (bergantung peninjau) |
| 2 | Fondasi: proyek Laravel + Inertia + Vue, tema, autentikasi username, persetujuan, skema basis data, JourneyService + middleware + tes, kerangka dan Beranda | 4 sampai 6 hari |
| 3 | Pretest dan posttest (Likert, simpan otomatis, kirim sekali, skor) | 3 sampai 4 hari |
| 4 | Modul belajar dan kuis | 3 sampai 4 hari |
| 5 | TTS terintegrasi (grid, input, periksa, hint, simpan di server) | 4 sampai 6 hari |
| 6 | Halaman Hasil dan rekap guru/admin (ekspor CSV) | 2 sampai 3 hari |
| 7 | Pengujian, keamanan, privasi, perbaikan, dan deploy | 4 sampai 6 hari |
| Fase 2 | Mode Sambung & Susun Huruf (3 sampai 4 hari), Tebak Kata Rahasia (2 sampai 3 hari), panel admin (Filament), dasbor guru lanjutan | menyusul |

Tahap 2 dirancang agar kunci perjalanan dan isolasi data sudah teruji sejak awal, karena semua tahap berikutnya bergantung pada keduanya.

## 17. Risiko dan Pertanyaan Terbuka

### Risiko dan mitigasi

| Risiko | Mitigasi |
| --- | --- |
| Data kesehatan dan data anak bocor atau disalahgunakan | Kumpulkan data minimal, tanpa nama asli; akses per pengguna; HTTPS; tanpa pelacak; tinjauan hukum |
| Persetujuan orang tua/wali tidak sah atau tidak tercatat | Rancang mekanisme jelas (lihat pertanyaan 3) dan simpan bukti persetujuan |
| Instrumen self-efficacy tidak valid sehingga hasil tidak bermakna | Gunakan instrumen baku atau yang disetujui peneliti; jangan membuat butir sendiri |
| Konten kesehatan keliru atau tidak sesuai tema | Tinjauan guru atau tenaga kesehatan sebelum rilis |
| Pengguna melewati kunci (misalnya lewat URL atau panggilan API) | Aturan kunci ditegakkan di server dan diuji |
| Koneksi seluler tidak stabil sehingga jawaban hilang | Simpan otomatis, antrean lokal, percobaan ulang, dan pesan status yang jelas |
| Lupa kata sandi tanpa email membuat pengguna terkunci | Pemulihan lewat guru/admin; kata sandi sederhana tetapi aman |
| Cakupan membesar dan waktu tidak cukup | MVP dibatasi pada alur utama; mode tambahan dan dasbor lanjutan ke Fase 2 |
| Pengguna kehilangan motivasi karena kunci ketat | Kunci hanya antar langkah; kuis tanpa nilai kelulusan; kemajuan terlihat jelas |

### Pertanyaan terbuka

1. Apakah ini bagian dari penelitian atau tugas akademik? Jika ya, siapa yang mengurus persetujuan etik dan apakah ada ketentuan metode pengambilan data?
2. Siapa yang menyediakan instrumen self-efficacy dan skala yang dipakai?
3. Bagaimana persetujuan orang tua/wali dikumpulkan (formulir kertas lewat sekolah, kode kelas dari guru, atau persetujuan daring)?
4. Siapa yang menyediakan dan meninjau materi 5 modul, kuis, dan soal TTS?
5. Siapa yang boleh melihat data (guru per kelas, peneliti, admin) dan dalam bentuk apa (agregat atau per orang)?
6. Apakah kunci antar modul harus berurutan, atau boleh bebas di dalam langkah "Belajar 5 modul"?
7. Apakah dua mode permainan tambahan tetap diinginkan, atau cukup TTS?
8. Apakah ada ketentuan dari pemberi tugas soal backend, hosting, wilayah server, bahasa, framework, atau tenggat?
9. Apakah soal TTS harus sama persis dengan poster, atau boleh disusun ulang dengan tema yang diperbaiki?
10. Apakah login memakai nama panggilan saja sudah cukup, atau pengguna wajib terhubung dengan identitas sekolah?

## 18. Daftar Perubahan dari v1.0

| Hal | v1.0 | v2.0 |
| --- | --- | --- |
| Jenis produk | Situs permainan statis | Aplikasi belajar dengan akun dan backend |
| Akun | Tidak ada | Ada (nama panggilan + kata sandi, persetujuan tercatat) |
| Pretest / posttest | Tidak ada | Ada, mengukur self-efficacy, dikerjakan sekali |
| Modul belajar | Hanya kartu fakta | 5 modul dengan kuis |
| Urutan | Bebas memilih mode | Terkunci bertahap, ditegakkan di server |
| Hasil | Skor kuis saja | Tab Hasil: pretest, posttest, selisih, skor modul |
| Mode permainan | 3 mode setara | TTS wajib di perjalanan; 2 mode lain jadi tambahan Fase 2 |
| Navigasi | Menu kartu mode | Tab bawah: Beranda, Belajar, TTS, Hasil |
| Tema visual | Hitam, pink, kuning (poster) | Putih dan pink, gradasi pink-merah, via CSS variables |
| Data | localStorage | Basis data server, localStorage hanya penyangga |
| Privasi | Tidak ada data pribadi | Data anak dan kesehatan: persetujuan, pembatasan akses, hak hapus |
| Hosting | Situs statis saja | Satu aplikasi Laravel (PHP + MySQL) |
| Tumpukan teknologi | Vue 3 + Vite statis | Laravel + Inertia + Vue 3 + MySQL, proyek dimulai dari awal (v2.1) |
| Perkiraan waktu | Sekitar 1 sampai 2 minggu | Sekitar 5 sampai 8 minggu termasuk konten dan tinjauan |
