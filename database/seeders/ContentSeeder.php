<?php

namespace Database\Seeders;

use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\MiniGameItem;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use App\Services\CrosswordLayout;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedModules();
        $this->seedAssessmentItems();
        $this->seedCrosswordWords();
        $this->seedCrosswordFacts();
        $this->seedMiniGameItems();
    }

    private function seedModules(): void
    {
        foreach ($this->moduleDefinitions() as $moduleNumber => $data) {
            $module = Module::updateOrCreate(
                ['module_number' => $moduleNumber],
                [
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'estimated_minutes' => 5,
                ],
            );

            foreach ($data['cards'] as $cardNumber => $card) {
                ModuleCard::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'card_number' => $cardNumber,
                    ],
                    [
                        'title' => $card['title'],
                        'body' => $card['body'],
                        'key_points' => $card['key_points'],
                    ],
                );
            }

            foreach ($data['questions'] as $questionNumber => $question) {
                QuizQuestion::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'question_number' => $questionNumber,
                    ],
                    [
                        'question' => $question['question'],
                        'options' => $question['options'],
                        'correct_index' => $question['correct_index'],
                        'explanation' => $question['explanation'],
                    ],
                );
            }
        }
    }

    /**
     * Definisi materi resmi 6 bagian (SMP Muhammadiyah 5 Surakarta) beserta 20 kata kunci TTS.
     *
     * @return array<int, array{
     *     title: string,
     *     description: string,
     *     cards: array<int, array{title: string, body: string, key_points: list<string>}>,
     *     questions: array<int, array{question: string, options: list<string>, correct_index: int, explanation: string}>
     * }>
     */
    private function moduleDefinitions(): array
    {
        return [
            1 => [
                'title' => 'Apa Itu Kanker Serviks dan HPV?',
                'description' => 'Kenali pengertian kanker, serviks (leher rahim), infeksi virus HPV tipe 16 & 18, dan tujuan belajar sejak usia remaja.',
                'cards' => [
                    1 => [
                        'title' => 'Tujuan Belajar & Pengenalan Program',
                        'body' => 'Materi ini terdiri atas enam bagian pendek sebagai bekal sebelum mengerjakan teka-teki silang. Kata yang dicetak tebal adalah kata kunci yang akan kamu temui lagi di teka-teki silang. Setelah belajar, kamu diharapkan mampu menjelaskan pengertian kanker serviks dan HPV, menyebutkan faktor risiko, menjelaskan pencegahan primer & sekunder, mencari informasi yang benar, serta meyakini kemampuan dirimu untuk mencegahnya.',
                        'key_points' => [
                            'Kata yang dicetak tebal merupakan 20 kata kunci teka-teki silang.',
                            'Tidak ada pertanyaan yang salah—jangan malu bertanya kepada guru atau tenaga kesehatan.',
                        ],
                    ],
                    2 => [
                        'title' => 'Apa Itu Kanker dan Serviks?',
                        'body' => '**Kanker** adalah penyakit serius ketika sel tubuh tumbuh tidak normal dan tidak terkendali. **Serviks** adalah nama lain leher **rahim**, yaitu bagian bawah rahim yang menghubungkan rahim dengan vagina. Kanker serviks tumbuh tepat di leher rahim.',
                        'key_points' => [
                            '**Kanker**: sel tubuh tumbuh tidak normal dan tidak terkendali.',
                            '**Serviks**: leher **rahim** yang menghubungkan rahim dengan vagina.',
                        ],
                    ],
                    3 => [
                        'title' => 'Virus HPV & Pentingnya Belajar Sejak Remaja',
                        'body' => 'Penyebab utamanya adalah infeksi virus **HPV** (Human Papillomavirus), terutama tipe 16 dan 18. Infeksi berarti virus masuk dan menetap di dalam tubuh. Sebagian besar infeksi HPV hilang sendiri, namun infeksi yang menetap lama dapat mengubah sel leher rahim sedikit demi sedikit hingga menjadi kanker. Di Indonesia ada sekitar 36.000 kasus baru setiap tahun. Kabar baiknya, penyakit ini dapat dicegah sejak usia remaja.',
                        'key_points' => [
                            'Penyebab utama: infeksi virus **HPV** (terutama tipe 16 dan 18).',
                            'Sekitar 36.000 kasus baru/tahun di Indonesia, namun dapat dicegah sejak usia remaja.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Bagian tubuh manakah yang dimaksud dengan istilah serviks?',
                        'options' => [
                            'Leher rahim yang menghubungkan rahim dengan vagina',
                            'Saluran pencernaan bagian bawah',
                            'Kelenjar getah bening di leher',
                            'Lapisan luar kulit perut',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Serviks adalah nama lain leher rahim, bagian bawah rahim perempuan tempat kanker serviks tumbuh.',
                    ],
                    2 => [
                        'question' => 'Virus penyebab utama kanker serviks—terutama tipe 16 dan 18—adalah...',
                        'options' => [
                            'Virus influenza',
                            'HPV (Human Papillomavirus)',
                            'Bakteri tifoid',
                            'Jamur kulit',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Penyebab utama kanker serviks adalah infeksi virus HPV, khususnya tipe 16 dan 18 yang menetap lama.',
                    ],
                    3 => [
                        'question' => 'Berapa perkiraan kasus baru kanker serviks per tahun di Indonesia menurut materi?',
                        'options' => [
                            'Sekitar 500 kasus',
                            'Sekitar 3.600 kasus',
                            'Sekitar 36.000 kasus',
                            'Seluruhnya tidak dapat dicegah',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Di Indonesia tercatat sekitar 36.000 kasus baru per tahun, namun kabar baiknya dapat dicegah sejak remaja.',
                    ],
                ],
            ],
            2 => [
                'title' => 'Apa yang Meningkatkan Risiko?',
                'description' => 'Pahami arti faktor risiko—termasuk infeksi HPV menetap, rokok, kekebalan tubuh lemah, dan perilaku berisiko.',
                'cards' => [
                    1 => [
                        'title' => 'Memahami Arti Faktor Risiko',
                        'body' => 'Faktor risiko hanya menambah peluang terpapar atau sakit; bukan berarti seseorang pasti terkena kanker serviks. Faktor risiko paling utama adalah **infeksi** HPV yang menetap dalam jangka waktu lama di dalam tubuh.',
                        'key_points' => [
                            'Faktor risiko menambah peluang sakit, bukan kepastian terkena.',
                            'Faktor utama adalah infeksi HPV yang menetap lama.',
                        ],
                    ],
                    2 => [
                        'title' => 'Bahaya Rokok dan Kekebalan Tubuh Lemah',
                        'body' => 'Kebiasaan merokok menjadi salah satu pemicu risiko. **Rokok** memuat zat berbahaya yang membuat tubuh lemah melawan virus HPV—asap rokok orang lain pun perlu dihindari. Selain itu, daya tahan atau **kekebalan** tubuh yang lemah membuat infeksi HPV lebih sulit hilang dari tubuh.',
                        'key_points' => [
                            'Jauhi **rokok** maupun asap rokok orang lain.',
                            'Daya tahan atau **kekebalan** yang lemah membuat virus sulit dibersihkan.',
                        ],
                    ],
                    3 => [
                        'title' => 'Perilaku Berisiko & Pemeriksaan Kesehatan',
                        'body' => 'Aktivitas seksual di usia muda dan sering berganti-ganti **pasangan** meningkatkan risiko karena HPV ditularkan melalui kontak seksual. Selain itu, kurangnya pemeriksaan kesehatan reproduksi membuat perubahan sel sulit terdeteksi lebih awal.',
                        'key_points' => [
                            'Hindari aktivitas seksual di usia muda dan berganti-ganti **pasangan**.',
                            'Pemeriksaan kesehatan reproduksi berperan penting saat sudah dewasa.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Manakah pernyataan yang tepat tentang faktor risiko kanker serviks?',
                        'options' => [
                            'Orang yang memiliki faktor risiko otomatis pasti sakit kanker',
                            'Faktor risiko hanya menambah peluang terpapar atau sakit, bukan kepastian',
                            'Asap rokok orang lain sama sekali tidak berpengaruh',
                            'Daya tahan tubuh tidak berhubungan dengan virus HPV',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Faktor risiko menambah peluang seseorang terpapar atau sakit, bukan berarti pasti terkena kanker serviks.',
                    ],
                    2 => [
                        'question' => 'Mengapa merokok dan paparan asap rokok perlu dihindari untuk mencegah kanker serviks?',
                        'options' => [
                            'Karena rokok memuat zat berbahaya yang membuat tubuh lemah melawan virus HPV',
                            'Karena rokok membunuh semua virus dalam tubuh',
                            'Karena asap rokok hanya mengganggu indra penciuman',
                            'Karena rokok menggantikan kebutuhan vaksinasi',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Zat berbahaya pada rokok melemahkan tubuh saat melawan infeksi HPV.',
                    ],
                    3 => [
                        'question' => 'Apa dampak daya tahan atau kekebalan tubuh yang lemah terhadap infeksi HPV?',
                        'options' => [
                            'Infeksi HPV langsung hilang seketika',
                            'Infeksi HPV menjadi lebih sulit hilang sehingga berisiko menetap',
                            'Virus HPV berubah menjadi vitamin',
                            'Tidak memengaruhi sel leher rahim sama sekali',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Kekebalan tubuh yang lemah membuat infeksi HPV lebih sulit hilang dan lebih mudah menetap.',
                    ],
                ],
            ],
            3 => [
                'title' => 'Pencegahan Primer: Menghindari Infeksi',
                'description' => 'Pelajari pencegahan primer lewat vaksinasi HPV (program sekolah usia 11 tahun / kelas 5 SD), pola hidup sehat, dan pergaulan positif.',
                'cards' => [
                    1 => [
                        'title' => 'Pencegahan Primer & Vaksinasi HPV',
                        'body' => '**Pencegahan** adalah usaha supaya penyakit tidak datang. **Vaksin** HPV adalah suntikan untuk melindungi tubuh dari virus HPV dan paling efektif diberikan sebelum terpapar. WHO menganjurkan vaksin untuk anak perempuan usia 9–14 tahun, dan di Indonesia imunisasi rutin HPV diberikan lewat program sekolah pada anak perempuan kelas 5 SD (usia 11 tahun).',
                        'key_points' => [
                            '**Pencegahan** primer bertujuan menghindari infeksi sebelum terjadi.',
                            '**Vaksin** HPV dianjurkan WHO usia 9–14 tahun (program Indonesia: kelas 5 SD / 11 tahun).',
                        ],
                    ],
                    2 => [
                        'title' => 'Membiasakan Hidup Sehat',
                        'body' => 'Selain vaksinasi, biasakan hidup **sehat** setiap hari: menjaga kebersihan organ reproduksi, tidak merokok maupun terpapar asap rokok, serta menjaga daya tahan tubuh dengan gizi seimbang, olahraga, dan istirahat cukup.',
                        'key_points' => [
                            'Hidup **sehat**: jaga kebersihan organ reproduksi dan tidak merokok.',
                            'Daya tahan tubuh prima membantu melawan infeksi.',
                        ],
                    ],
                    3 => [
                        'title' => 'Memilih Teman dan Menjaga Pergaulan',
                        'body' => 'Remaja dapat melindungi diri dengan menghindari perilaku seksual berisiko serta memilih **teman** bergaul yang baik agar terhindar dari perilaku berisiko yang dapat merugikan kesehatan masa depan.',
                        'key_points' => [
                            'Pilihlah **teman** bergaul yang mendukung kebiasaan sehat dan positif.',
                            'Hindari perilaku berisiko sejak usia remaja.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Di Indonesia, imunisasi rutin HPV melalui program sekolah diberikan pada...',
                        'options' => [
                            'Anak perempuan kelas 5 SD (usia 11 tahun)',
                            'Hanya lansia di atas 60 tahun',
                            'Siswa perguruan tinggi saja',
                            'Setelah seseorang mengalami kanker stadium lanjut',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'WHO menganjurkan usia 9–14 tahun, dan di Indonesia imunisasi rutin diberikan pada siswi kelas 5 SD (usia 11 tahun).',
                    ],
                    2 => [
                        'question' => 'Kapan vaksin HPV paling efektif diberikan?',
                        'options' => [
                            'Hanya setelah usia 50 tahun',
                            'Sebelum seseorang terpapar virus HPV',
                            'Saat virus sudah menetap puluhan tahun',
                            'Setelah berhenti menjaga kebersihan diri',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Vaksin HPV bekerja optimal melindungi tubuh apabila diberikan sebelum seseorang terpapar virus HPV.',
                    ],
                    3 => [
                        'question' => 'Manakah kebiasaan sehari-hari yang termasuk pencegahan primer kanker serviks?',
                        'options' => [
                            'Menjaga kebersihan organ reproduksi, tidak merokok, dan memilih teman bergaul yang baik',
                            'Sering terpapar asap rokok di lingkungan sekitar',
                            'Menolak informasi kesehatan dari sekolah',
                            'Mengabaikan daya tahan tubuh',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Hidup sehat, bebas rokok, menjaga kebersihan reproduksi, dan pergaulan positif merupakan pilar pencegahan primer.',
                    ],
                ],
            ],
            4 => [
                'title' => 'Pencegahan Sekunder: Skrining',
                'description' => 'Kenali apa itu skrining dini (HPV DNA, IVA, sitologi) dan kapan usia anjuran melakukannya saat dewasa.',
                'cards' => [
                    1 => [
                        'title' => 'Apa Itu Skrining?',
                        'body' => '**Skrining** adalah pemeriksaan ke tenaga kesehatan untuk mengecek lebih awal sebelum sel berubah menjadi kanker. Pemeriksaan ini merupakan bagian dari pencegahan sekunder.',
                        'key_points' => [
                            '**Skrining** mendeteksi perubahan sel leher rahim lebih awal sebelum menjadi kanker.',
                            'Semakin awal ditemukan, semakin mudah ditangani.',
                        ],
                    ],
                    2 => [
                        'title' => 'Jenis Pemeriksaan Skrining',
                        'body' => 'Pemeriksaan skrining dapat berupa tes HPV DNA, tes IVA (Inspeksi Visual Asam Asetat), atau pemeriksaan sitologi (Pap smear), disesuaikan dengan layanan kesehatan yang tersedia.',
                        'key_points' => [
                            'Jenis tes skrining: HPV DNA, IVA, atau sitologi.',
                            'Dilakukan di fasilitas kesehatan sesuai ketersediaan layanan.',
                        ],
                    ],
                    3 => [
                        'title' => 'Usia Anjuran Skrining (Saat Dewasa)',
                        'body' => 'WHO menganjurkan skrining mulai usia 30 tahun, atau usia 25 tahun bagi perempuan yang hidup dengan HIV. Jadi skrining bukan pemeriksaan untuk **remaja** SMP, tetapi dilakukan saat dewasa. Kamu perlu tahu sekarang agar nanti mau dan berani melakukannya.',
                        'key_points' => [
                            'Anjuran WHO: mulai usia 30 tahun (atau 25 tahun bila hidup dengan HIV).',
                            'Skrining bukan untuk **remaja** SMP, melainkan bekal pengetahuan agar berani saat dewasa.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Apakah tujuan utama pemeriksaan skrining dalam pencegahan sekunder?',
                        'options' => [
                            'Mengecek lebih awal ke tenaga kesehatan sebelum sel berubah menjadi kanker',
                            'Menggantikan seluruh pola hidup sehat',
                            'Memberikan kekebalan langsung seperti suntikan',
                            'Dilakukan setiap minggu oleh siswa SMP',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Skrining bertujuan mendeteksi perubahan sel serviks lebih awal sebelum berkembang menjadi kanker.',
                    ],
                    2 => [
                        'question' => 'Manakah contoh jenis pemeriksaan skrining kanker serviks yang disebutkan dalam materi?',
                        'options' => [
                            'Rontgen tulang tangan',
                            'Tes HPV DNA, IVA, atau sitologi',
                            'Tes golongan darah saja',
                            'Pemeriksaan mata berkala',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Pemeriksaan skrining dapat berupa tes HPV DNA, IVA, atau sitologi sesuai fasilitas layanan yang tersedia.',
                    ],
                    3 => [
                        'question' => 'Mulai usia berapakah WHO menganjurkan pemeriksaan skrining bagi perempuan secara umum?',
                        'options' => [
                            'Usia 11 tahun (kelas 5 SD)',
                            'Usia 13 tahun (SMP)',
                            'Usia 30 tahun (atau 25 tahun bagi perempuan yang hidup dengan HIV)',
                            'Hanya setelah usia 70 tahun',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Skrining dianjurkan mulai usia 30 tahun (atau 25 tahun untuk perempuan dengan HIV), bukan pemeriksaan bagi remaja SMP.',
                    ],
                ],
            ],
            5 => [
                'title' => 'Mencari Informasi & Bertanya dengan Tepat',
                'description' => 'Bedakan sumber informasi tepercaya, pahami peran persetujuan orangtua, guru (termasuk guru BK), dan dokter.',
                'cards' => [
                    1 => [
                        'title' => 'Edukasi & Sumber Informasi Tepercaya',
                        'body' => '**Edukasi** adalah kegiatan belajar tentang kesehatan, seperti yang sedang kamu ikuti sekarang. Carilah **informasi** yang benar dari sumber tepercaya karena informasi dari internet atau teman sebaya belum tentu akurat dan mudah menimbulkan salah paham.',
                        'key_points' => [
                            '**Edukasi** membantu remaja memahami fakta kesehatan secara benar.',
                            'Selalu periksa kebenaran **informasi** sebelum mempercayainya.',
                        ],
                    ],
                    2 => [
                        'title' => 'Bicarakan dengan Orangtua dan Guru',
                        'body' => 'Bicarakan pencegahan kanker serviks dengan orangtua (ayah dan ibu), karena persetujuan mereka diperlukan agar kamu bisa divaksin. Di sekolah, bertanyalah kepada **guru**—termasuk guru bimbingan konseling—yang dapat memberikan saran kesehatan.',
                        'key_points' => [
                            'Persetujuan orangtua diperlukan untuk pemberian vaksin HPV pada remaja.',
                            'Kamu bisa berdiskusi dengan **guru** maupun guru bimbingan konseling di sekolah.',
                        ],
                    ],
                    3 => [
                        'title' => 'Berkonsultasi dengan Dokter / Tenaga Kesehatan',
                        'body' => 'Jangan ragu bertanya kepada **dokter** atau tenaga kesehatan lain mengenai vaksinasi HPV, jadwal imunisasi, maupun kesehatan reproduksi. Informasi medis yang tepat membuatmu dan orangtua lebih tenang mengambil keputusan.',
                        'key_points' => [
                            '**Dokter** dan tenaga kesehatan adalah rujukan tepat untuk bertanya soal vaksin dan kesehatan reproduksi.',
                            'Tidak ada pertanyaan yang salah—jangan malu bertanya.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Mengapa remaja perlu berhati-hati terhadap informasi kesehatan dari internet atau teman sebaya?',
                        'options' => [
                            'Karena informasi internet dan teman sebaya belum tentu akurat sehingga mudah menimbulkan salah paham',
                            'Karena dokter tidak pernah membahas vaksinasi',
                            'Karena semua materi belajar tidak boleh dibaca ulang',
                            'Karena informasi kesehatan hanya milik orang dewasa',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Sumber internet atau teman sebaya belum tentu akurat, sehingga informasi perlu dicari dari sumber tepercaya.',
                    ],
                    2 => [
                        'question' => 'Siapakah pihak di sekolah yang disebutkan dapat memberi saran kesehatan bagi siswa?',
                        'options' => [
                            'Guru, termasuk guru bimbingan konseling',
                            'Orang asing di luar sekolah',
                            'Akun anonim media sosial',
                            'Penjaga parkir umum',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Siswa dapat bertanya kepada guru di sekolah, termasuk guru bimbingan konseling (BK).',
                    ],
                    3 => [
                        'question' => 'Mengapa pencegahan dan rencana vaksinasi perlu dibicarakan dengan orangtua?',
                        'options' => [
                            'Agar orangtua bisa memberi persetujuan dan dukungan bagi remaja untuk divaksin',
                            'Karena orangtua yang mengerjakan teka-teki silang siswa',
                            'Karena remaja tidak boleh bertanya ke dokter',
                            'Karena vaksinasi tidak memerlukan persetujuan keluarga',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Persetujuan orangtua diperlukan agar remaja sekolah dapat mengikuti vaksinasi HPV.',
                    ],
                ],
            ],
            6 => [
                'title' => 'Yakin bahwa Kamu Mampu (Self-Efficacy)',
                'description' => 'Tumbuhkan keyakinan diri melalui empat sumber Bandura agar berani mencari informasi, bertanya, dan melakukan pencegahan.',
                'cards' => [
                    1 => [
                        'title' => 'Arti Keyakinan Diri dalam Pencegahan',
                        'body' => 'Tahu saja belum cukup; kamu juga perlu **keyakinan**, yaitu rasa percaya bahwa kamu mampu melakukan sesuatu (self-efficacy). Dalam pencegahan kanker serviks, artinya kamu yakin mampu mencari informasi yang benar, berani berbicara dengan **orangtua** agar mendukung dan menyetujui vaksinasi, bertanya kepada guru atau dokter, serta memilih tindakan yang menjaga kesehatan.',
                        'key_points' => [
                            '**Keyakinan** (self-efficacy): yakin mampu mencari info benar, berbicara dengan **orangtua**, dan menjaga kesehatan.',
                            'Pengetahuan perlu disertai keberanian bertindak.',
                        ],
                    ],
                    2 => [
                        'title' => '4 Sumber Keyakinan Diri (Bandura, 2006)',
                        'body' => 'Keyakinan diri tumbuh dari empat sumber yang kamu alami hari ini: (1) Pengalaman berhasil (mastery experience) saat berhasil menyelesaikan teka-teki silang sendiri; (2) Melihat orang lain berhasil (vicarious experience) saat melihat teman sekelas juga berhasil; (3) Dorongan orang lain (verbal persuasion) berupa semangat dari **orangtua** maupun fasilitator ("Kamu pasti bisa"); dan (4) Kondisi fisik dan perasaan santai serta tidak menakutkan (physiological & affective states).',
                        'key_points' => [
                            'Pengalaman berhasil & melihat teman berhasil memperkuat keyakinan.',
                            'Dukungan **orangtua**, semangat "Kamu pasti bisa", dan suasana santai menumbuhkan keberanian.',
                        ],
                    ],
                    3 => [
                        'title' => 'Pesan Utama & Sumber Referensi',
                        'body' => 'Pesan utama: dengan cara yang sama saat kamu menyelesaikan teka-teki silang ini, kamu mampu melakukan pencegahan kanker serviks. Sumber resmi materi: World Health Organization (2024); Kementerian Kesehatan Republik Indonesia (2023); Ellingson et al. (2023); Bandura (2006).',
                        'key_points' => [
                            'Pesan utama: kamu mampu mencegah kanker serviks sama seperti menuntaskan TTS ini.',
                            'Sumber: WHO (2024), Kemenkes RI (2023), Ellingson et al. (2023), Bandura (2006).',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Dalam konteks pencegahan kanker serviks, apa arti keyakinan diri (self-efficacy)?',
                        'options' => [
                            'Rasa percaya bahwa kamu mampu mencari info benar, bertanya, dan memilih tindakan menjaga kesehatan',
                            'Hanya menghafal definisi medis tanpa pernah bertanya',
                            'Menyerah jika teman merasa ragu',
                            'Mengandalkan informasi tidak jelas dari internet',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Self-efficacy adalah rasa percaya diri bahwa kamu mampu mencari informasi benar, bertanya, dan mempertahankan pilihan hidup sehat.',
                    ],
                    2 => [
                        'question' => 'Manakah contoh sumber keyakinan "pengalaman berhasil" (mastery experience) dalam kegiatan hari ini?',
                        'options' => [
                            'Melihat poster dinding dari jauh',
                            'Berhasil menyelesaikan teka-teki silang secara mandiri',
                            'Suasana kelas yang tegang dan menakutkan',
                            'Menutup buku tanpa mencoba',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Berhasil menuntaskan teka-teki silang sendiri memberi pengalaman keberhasilan langsung (mastery experience).',
                    ],
                    3 => [
                        'question' => 'Mengapa suasana belajar santai saat mengerjakan TTS juga termasuk sumber keyakinan diri menurut Bandura?',
                        'options' => [
                            'Karena termasuk kondisi fisik dan perasaan (physiological & affective states) yang nyaman dan tidak menakutkan',
                            'Karena menggantikan seluruh pemeriksaan medis',
                            'Karena membuat siswa lupa seluruh materi',
                            'Karena hanya berlaku bagi tenaga medis',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Bandura (2006) menyebut kondisi fisik dan perasaan yang tenang/tidak menakutkan membantu menumbuhkan keyakinan diri.',
                    ],
                ],
            ],
        ];
    }

    private function seedAssessmentItems(): void
    {
        $scale = AssessmentItem::defaultScale();

        // Kuesioner Self-Efficacy Remaja (Lismidiati et al., 2022) - 23 pernyataan favorable (STS=1 .. SS=5)
        $statements = [
            1 => 'Saya yakin bahwa saya mampu menjaga diri saya dari infeksi HPV',
            2 => 'Saya yakin bahwa saya tidak akan tertular infeksi menular seksual seperti infeksi HPV',
            3 => 'Saya yakin bahwa saya tidak akan terlibat dalam pergaulan bebas',
            4 => 'Saya yakin bahwa saya tidak akan memilih teman bergaul yang memiliki perilaku negatif',
            5 => 'Saya yakin saya mampu memilih teman bergaul saya',
            6 => 'Saya yakin dapat divaksinasi HPV meskipun saya masih sekolah',
            7 => 'Saya yakin dapat divaksinasi HPV atas persetujuan orang tua saya',
            8 => 'Saya yakin bahwa saya dapat divaksinasi HPV, meskipun khawatir akan membuat saya nyeri',
            9 => 'Saya yakin bahwa saya dapat divaksinasi HPV meskipun teman saya mengecilkan hati saya',
            10 => 'Saya yakin bahwa anjuran dokter/tenaga kesehatan dapat mendorong orang tua saya untuk bersedia memfasilitasi saya dalam pemberian vaksinasi HPV',
            11 => 'Saya yakin bahwa saya dapat divaksinasi HPV sesuai dengan jadwal yang ditentukan',
            12 => 'Saya yakin bahwa saya dapat divaksinasi HPV jika orang tua saya dapat membeli vaksin',
            13 => 'Saya yakin akan mendapatkan informasi tentang vaksinasi HPV yang mendorong saya bersedia untuk divaksinasi HPV',
            14 => 'Saya yakin persetujuan dari orang tua mendorong saya untuk bersedia divaksinasi HPV',
            15 => 'Saya yakin anjuran guru dapat mendorong saya untuk bersedia divaksinasi HPV',
            16 => 'Saya yakin anjuran teman sebaya mendorong saya untuk bersedia divaksinasi HPV',
            17 => 'Saya yakin orang tua saya akan setuju kalau saya menabung untuk kesehatan di sekolah',
            18 => 'Saya yakin saya bisa menabung demi kesehatan reproduksi saya',
            19 => 'Saya yakin tidak ada hambatan bagi saya dalam menabung untuk biaya pencegahan masalah kesehatan reproduksi',
            20 => 'Saya yakin saya dapat mengatasi hambatan yang akan mengganggu saya untuk menabung untuk kesehatan reproduksi',
            21 => 'Saya yakin, jika saya rajin menabung, saya dapat divaksinasi HPV',
            22 => 'Saya yakin jika vaksinasi HPV diberikan secara gratis, akan menjadi pertimbangan bagi saya untuk dapat divaksinasi',
            23 => 'Saya yakin jika harus membayar biaya vaksinasi HPV sebesar Rp.1.500.000, saya tetap bersedia.',
        ];

        AssessmentItem::query()
            ->whereNotIn('item_number', array_keys($statements))
            ->delete();

        foreach ($statements as $itemNumber => $statement) {
            AssessmentItem::updateOrCreate(
                ['item_number' => $itemNumber],
                [
                    'statement' => $statement,
                    'is_reverse' => false,
                    'scale_min' => $scale['min'],
                    'scale_max' => $scale['max'],
                    'scale_labels' => $scale['labels'],
                ],
            );
        }
    }

    private function seedCrosswordWords(): void
    {
        // TTS menjadi kuis di akhir setiap modul: 20 kata resmi dibagi pada Modul 1-6
        // agar selaras dengan 6 Bagian materi belajar.
        $byModule = [
            1 => [
                ['mendatar', 'KANKER', 1, 0, 'Penyakit serius karena sel tubuh tumbuh tidak normal dan tidak terkendali'],
                ['menurun', 'RAHIM', 1, 5, 'Kanker serviks tumbuh di leher ...'],
                ['mendatar', 'HPV', 3, 5, 'Nama virus penyebab utama kanker serviks, terutama tipe 16 dan 18 (3 huruf)'],
                ['menurun', 'SERVIKS', 0, 7, 'Nama lain leher rahim, bagian tubuh perempuan tempat kanker ini tumbuh'],
            ],
            2 => [
                ['mendatar', 'ROKOK', 0, 2, 'Barang berbahaya yang membuat tubuh lemah melawan virus; jauhi asapnya!'],
                ['menurun', 'KEKEBALAN', 0, 4, 'Daya tahan tubuh untuk melawan virus agar infeksi tidak menetap'],
                ['mendatar', 'INFEKSI', 2, 0, 'Kondisi saat virus HPV masuk dan menetap lama sebagai faktor risiko utama'],
                ['mendatar', 'PASANGAN', 7, 1, 'Sering berganti-ganti ... saat dewasa meningkatkan risiko tertular HPV'],
            ],
            3 => [
                ['mendatar', 'PENCEGAHAN', 5, 0, 'Usaha supaya penyakit tidak datang, seperti vaksinasi dan hidup sehat'],
                ['menurun', 'VAKSIN', 0, 2, 'Suntikan untuk melindungi tubuh dari virus HPV'],
                ['menurun', 'SEHAT', 4, 4, 'Biasakan hidup ... untuk mencegah kanker serviks'],
                ['menurun', 'TEMAN', 1, 9, 'Pilihlah ... bergaul yang baik agar terhindar dari perilaku berisiko'],
            ],
            4 => [
                ['mendatar', 'SKRINING', 0, 0, 'Pemeriksaan ke tenaga kesehatan untuk mengecek lebih awal, dilakukan saat dewasa'],
                ['menurun', 'REMAJA', 0, 2, 'Skrining dilakukan saat dewasa, bukan pemeriksaan untuk ... SMP'],
            ],
            5 => [
                ['mendatar', 'INFORMASI', 4, 0, 'Carilah ... yang benar dari sumber yang bisa dipercaya'],
                ['menurun', 'EDUKASI', 0, 6, 'Kegiatan belajar tentang kesehatan, seperti yang sedang kamu ikuti sekarang'],
                ['menurun', 'GURU', 2, 4, 'Orang yang mengajar di sekolah (termasuk BK) dan bisa memberi saran kesehatan'],
                ['mendatar', 'DOKTER', 1, 6, 'Tenaga kesehatan yang bisa kamu tanya tentang vaksin dan kesehatan reproduksi'],
            ],
            6 => [
                ['mendatar', 'KEYAKINAN', 2, 0, 'Rasa percaya bahwa kamu mampu melakukan pencegahan (self-efficacy)'],
                ['menurun', 'ORANGTUA', 0, 3, 'Ayah dan ibu, yang perlu memberi dukungan dan persetujuan agar kamu bisa divaksin'],
            ],
        ];

        CrosswordWord::query()->delete();

        foreach ($byModule as $moduleNumber => $words) {
            $rawWords = array_map(static fn (array $row): array => [
                'direction' => $row[0],
                'answer' => $row[1],
                'row' => $row[2],
                'col' => $row[3],
                'clue' => $row[4],
            ], $words);

            $layout = CrosswordLayout::fromWords($rawWords);

            foreach ($layout->wordsWithAnswers() as $word) {
                CrosswordWord::create([
                    'module_number' => $moduleNumber,
                    'number' => $word['number'],
                    'direction' => $word['direction'],
                    'answer' => $word['answer'],
                    'clue' => $word['clue'],
                    'row' => $word['row'],
                    'col' => $word['col'],
                ]);
            }
        }
    }

    private function seedCrosswordFacts(): void
    {
        $facts = [
            1 => 'Kanker serviks tumbuh di leher rahim dan sebagian besar dipicu oleh infeksi virus HPV (terutama tipe 16 dan 18) yang menetap, sehingga pencegahan sejak usia remaja sangat penting.',
            2 => 'Vaksinasi HPV, dukungan orangtua, informasi tepercaya dari guru atau dokter, serta keyakinan diri membantu remaja terlindung sejak dini.',
            3 => 'Biasakan pola hidup sehat, jauhi rokok, pilih pergaulan teman yang baik, dan lakukan skrining dini saat dewasa agar risiko kanker serviks dapat ditekan.',
        ];

        foreach ($facts as $urutan => $teks) {
            CrosswordFact::updateOrCreate(
                ['urutan' => $urutan],
                ['teks' => $teks],
            );
        }
    }

    private function seedMiniGameItems(): void
    {
        foreach (MiniGameItem::defaultSeedRows() as $row) {
            MiniGameItem::updateOrCreate(
                [
                    'game_type' => $row['game_type'],
                    'sort_order' => $row['sort_order'],
                ],
                $row,
            );
        }
    }
}
