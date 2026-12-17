<?php

namespace Database\Seeders;

use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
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
    }

    private function seedModules(): void
    {
        $modulesData = [
            1 => [
                'title' => 'Mengenal Serviks dan Kanker Serviks',
                'description' => 'Pahami apa itu serviks (leher rahim), bagaimana kanker serviks terjadi, dan mengapa edukasi sejak remaja penting.',
                'cards' => [
                    1 => [
                        'title' => 'Apa Itu Serviks?',
                        'body' => 'Serviks adalah sebutan untuk leher rahim, yaitu bagian bawah rahim pada sistem reproduksi perempuan yang menghubungkan rahim dengan vagina. Mengenali fungsi organ tubuh sendiri membantu remaja lebih peduli menjaga kesehatannya sejak dini.',
                        'key_points' => [
                            'Serviks berarti leher rahim pada tubuh perempuan.',
                            'Menjaga kesehatan serviks merupakan bagian penting dari kesehatan reproduksi.',
                        ],
                    ],
                    2 => [
                        'title' => 'Mengenal Kanker Serviks',
                        'body' => 'Kanker serviks adalah penyakit serius ketika sel-sel di leher rahim tumbuh tidak normal dan tidak terkendali. Perubahan sel ini umumnya berkembang perlahan dalam jangka waktu lama setelah terjadinya infeksi yang menetap.',
                        'key_points' => [
                            'Kanker terjadi akibat pertumbuhan sel tubuh yang tidak normal dan tidak terkendali.',
                            'Perubahan sel serviks biasanya berkembang secara bertahap.',
                        ],
                    ],
                    3 => [
                        'title' => 'Mengapa Remaja Perlu Belajar Sekarang?',
                        'body' => 'Tahap awal gangguan pada serviks sering kali tidak menimbulkan rasa sakit atau keluhan yang langsung terasa. Karena itu, edukasi sejak usia remaja penting agar kamu tahu cara pencegahan sebelum risiko muncul di masa dewasa.',
                        'key_points' => [
                            'Infeksi awal sering tidak menunjukkan gejala yang mudah disadari.',
                            'Edukasi kesehatan sejak remaja menjadi bekal perlindungan jangka panjang.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Bagian tubuh manakah yang dimaksud dengan istilah serviks?',
                        'options' => [
                            'Leher rahim pada sistem reproduksi perempuan',
                            'Saluran pencernaan bagian bawah',
                            'Kelenjar getah bening di leher',
                            'Lapisan luar kulit perut',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Serviks adalah nama lain untuk leher rahim, bagian bawah rahim perempuan.',
                    ],
                    2 => [
                        'question' => 'Apa yang terjadi pada sel tubuh saat seseorang mengalami kanker?',
                        'options' => [
                            'Sel berhenti membelah sama sekali',
                            'Sel tumbuh tidak normal dan tidak terkendali',
                            'Sel berubah menjadi sel darah merah semua',
                            'Sel langsung hilang dalam satu hari',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Kanker ditandai dengan pertumbuhan sel yang tidak normal dan tidak terkendali.',
                    ],
                    3 => [
                        'question' => 'Mengapa edukasi pencegahan kanker serviks penting dimulai sejak remaja?',
                        'options' => [
                            'Karena gangguan awal sering tidak bergejala sehingga pencegahan perlu dilakukan lebih dini',
                            'Karena kanker serviks hanya terjadi pada anak sekolah dasar',
                            'Karena informasi kesehatan tidak diperlukan lagi saat dewasa',
                            'Karena penyakit ini selalu menular melalui udara',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Infeksi awal sering tanpa gejala, sehingga pengetahuan dan langkah pencegahan sejak remaja sangat membantu melindungi diri.',
                    ],
                ],
            ],
            2 => [
                'title' => 'HPV: Apa Itu dan Bagaimana Penularannya',
                'description' => 'Kenali virus HPV sebagai penyebab utama kanker serviks, cara infeksi menetap, serta pentingnya sumber informasi tepercaya.',
                'cards' => [
                    1 => [
                        'title' => 'Mengenal Virus HPV',
                        'body' => 'HPV (Human Papillomavirus) adalah nama virus yang menjadi penyebab utama kanker serviks. Sebagian besar kasus kanker serviks berkaitan erat dengan infeksi HPV tipe risiko tinggi.',
                        'key_points' => [
                            'HPV merupakan virus penyebab utama kanker serviks.',
                            'Ada berbagai tipe HPV, dan tipe risiko tinggi perlu dicegah sejak dini.',
                        ],
                    ],
                    2 => [
                        'title' => 'Infeksi HPV dan Kekebalan Tubuh',
                        'body' => 'Infeksi terjadi ketika virus masuk ke dalam tubuh. Pada banyak orang, daya tahan tubuh atau sistem kekebalan mampu melawan virus, tetapi bila infeksi HPV risiko tinggi menetap lama, sel serviks bisa mengalami perubahan berbahaya.',
                        'key_points' => [
                            'Infeksi adalah kondisi saat virus masuk dan menetap di tubuh.',
                            'Daya tahan tubuh yang kuat membantu melawan infeksi virus.',
                        ],
                    ],
                    3 => [
                        'title' => 'Sumber Informasi yang Tepercaya',
                        'body' => 'Saat mencari tahu soal HPV dan kesehatan reproduksi, pastikan kamu memperoleh informasi yang benar dari sumber tepercaya seperti dokter, tenaga kesehatan di puskesmas, guru di sekolah, atau media edukasi resmi seperti SEHATI.',
                        'key_points' => [
                            'Konsultasikan pertanyaan kesehatan kepada dokter atau guru.',
                            'Hindari memercayai hoaks kesehatan tanpa memeriksa sumbernya.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Virus apa yang menjadi penyebab utama terjadinya kanker serviks?',
                        'options' => [
                            'Virus influenza musiman',
                            'Virus HPV (Human Papillomavirus)',
                            'Bakteri penyebab tifus',
                            'Jamur kulit biasa',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Sebagian besar kasus kanker serviks dipicu oleh infeksi HPV tipe risiko tinggi yang menetap.',
                    ],
                    2 => [
                        'question' => 'Apa peran sistem kekebalan tubuh terhadap virus yang masuk?',
                        'options' => [
                            'Membantu virus berkembang biak lebih cepat',
                            'Menggantikan fungsi lambung mencerna makanan',
                            'Menjadi daya tahan tubuh untuk melawan infeksi penyakit',
                            'Menghilangkan kebutuhan terhadap edukasi kesehatan',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Sistem kekebalan adalah pertahanan alami tubuh untuk melawan kuman dan virus.',
                    ],
                    3 => [
                        'question' => 'Kepada siapa remaja sebaiknya bertanya untuk mendapatkan informasi tepercaya tentang HPV?',
                        'options' => [
                            'Rumor tanpa sumber di media sosial',
                            'Dokter, tenaga kesehatan, atau guru di sekolah',
                            'Orang asing yang tidak jelas keahliannya',
                            'Pesan berantai yang belum terverifikasi',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Tenaga kesehatan (dokter/puskesmas) dan guru di sekolah merupakan sumber informasi tepercaya bagi remaja.',
                    ],
                ],
            ],
            3 => [
                'title' => 'Faktor Risiko, Mitos, dan Fakta',
                'description' => 'Kenali kebiasaan yang meningkatkan risiko seperti rokok dan pergaulan berisiko, serta bedakan mitos dan fakta.',
                'cards' => [
                    1 => [
                        'title' => 'Jauhi Rokok dan Asap Rokok',
                        'body' => 'Rokok adalah barang berbahaya yang melemahkan daya tahan tubuh untuk melawan virus, termasuk infeksi HPV. Zat kimia pada asap rokok-baik perokok aktif maupun pasif-juga dapat merusak kesehatan sel serviks.',
                        'key_points' => [
                            'Merokok dan paparan asap rokok meningkatkan risiko kerusakan sel serviks.',
                            'Menjauhi rokok membantu menjaga kekebalan tubuh tetap optimal.',
                        ],
                    ],
                    2 => [
                        'title' => 'Memilih Pergaulan dan Perilaku Aman',
                        'body' => 'Memilih teman bergaul yang positif membantu remaja terhindar dari perilaku berisiko seperti pergaulan bebas. Saat dewasa kelak, sering berganti-ganti pasangan juga memperbesar risiko penularan infeksi HPV.',
                        'key_points' => [
                            'Pilih teman bergaul yang mendukung kebiasaan positif.',
                            'Hindari perilaku berisiko yang mempermudah penularan infeksi menular seksual.',
                        ],
                    ],
                    3 => [
                        'title' => 'Membedakan Mitos dan Fakta',
                        'body' => 'Kanker serviks bukanlah penyakit keturunan yang pasti diwariskan, dan pencegahannya tidak perlu menunggu dewasa. Langkah pencegahan seperti edukasi, vaksinasi HPV, dan hidup sehat justru efektif dimulai saat remaja.',
                        'key_points' => [
                            'Fakta: Kanker serviks terutama dipicu oleh infeksi HPV, bukan semata-mata keturunan.',
                            'Fakta: Pencegahan dapat dimulai sejak usia remaja.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Mengapa remaja perlu menjauhi rokok dan asap rokok untuk pencegahan kanker serviks?',
                        'options' => [
                            'Karena asap rokok melemahkan daya tahan tubuh dan merusak sel',
                            'Karena asap rokok menyembuhkan infeksi virus secara instan',
                            'Karena rokok hanya memengaruhi warna rambut',
                            'Karena perokok pasif kebal terhadap semua virus',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Zat berbahaya dalam rokok melemahkan kekebalan tubuh melawan infeksi HPV serta meningkatkan risiko kerusakan sel serviks.',
                    ],
                    2 => [
                        'question' => 'Manakah pernyataan berikut yang merupakan FAKTA mengenai kanker serviks?',
                        'options' => [
                            'Kanker serviks pasti diturunkan secara genetik dari orang tua ke anak',
                            'Pencegahan kanker serviks hanya berguna setelah seseorang lansia',
                            'Kanker serviks dapat dicegah sejak dini melalui vaksinasi dan gaya hidup sehat',
                            'Infeksi HPV selalu langsung terasa sakit pada hari pertama',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Vaksinasi HPV, edukasi, dan pola hidup sehat sejak remaja merupakan upaya pencegahan yang efektif.',
                    ],
                    3 => [
                        'question' => 'Perilaku pergaulan manakah yang membantu remaja terlindung dari risiko tertular HPV?',
                        'options' => [
                            'Mengikuti teman yang merokok setiap hari',
                            'Memilih teman bergaul yang baik dan menjauhi pergaulan bebas',
                            'Mengabaikan nasihat orang tua dan guru soal kesehatan',
                            'Sering berganti pasangan ketika dewasa nanti',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Memilih lingkungan pertemanan yang sehat membantu remaja terhindar dari perilaku berisiko.',
                    ],
                ],
            ],
            4 => [
                'title' => 'Vaksinasi HPV dan Keyakinan Diri',
                'description' => 'Pelajari manfaat vaksinasi HPV, peran orang tua dan sekolah, serta cara membangun keyakinan diri (self-efficacy).',
                'cards' => [
                    1 => [
                        'title' => 'Perlindungan dengan Vaksin HPV',
                        'body' => 'Vaksin HPV adalah suntikan untuk melindungi tubuh dari infeksi virus HPV penyebab utama kanker serviks. Vaksin bekerja melatih sistem kekebalan membentuk pertahanan sebelum tubuh terpapar virus.',
                        'key_points' => [
                            'Vaksin HPV melindungi tubuh dari tipe HPV penyebab utama kanker serviks.',
                            'Vaksin paling efektif diberikan sesuai jadwal pada usia remaja.',
                        ],
                    ],
                    2 => [
                        'title' => 'Dukungan Orang Tua, Guru, dan Dokter',
                        'body' => 'Sebagai remaja usia sekolah, kamu memerlukan persetujuan orang tua (ayah dan ibu) untuk menerima vaksinasi HPV. Anjuran dokter atau tenaga kesehatan serta informasi dari guru dapat membantu orang tua mendukung langkah ini.',
                        'key_points' => [
                            'Diskusikan manfaat vaksin HPV dengan orang tua di rumah.',
                            'Penjelasan dokter dan guru membantu orang tua mengambil keputusan tepat.',
                        ],
                    ],
                    3 => [
                        'title' => 'Membangun Keyakinan Diri (Self-Efficacy)',
                        'body' => 'Keyakinan diri adalah rasa percaya bahwa kamu mampu melakukan tindakan menjaga kesehatan-seperti berani bertanya, tidak takut rasa nyeri ringan saat disuntik, dan konsisten menabung atau menjaga kesehatan reproduksi.',
                        'key_points' => [
                            'Keyakinan diri membuatmu lebih siap mengambil langkah pencegahan.',
                            'Menabung dan berkomunikasi baik dengan orang tua mendukung kesiapan vaksinasi.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Bagaimana cara kerja vaksin HPV dalam melindungi tubuh?',
                        'options' => [
                            'Melatih sistem imun tubuh membentuk perlindungan sebelum terpapar HPV',
                            'Menghilangkan semua kebutuhan makan makanan bergizi',
                            'Mengganti seluruh sel rahim secara permanen',
                            'Menyembuhkan luka luar akibat jatuh',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Vaksin HPV merangsang sistem kekebalan tubuh agar siap melawan virus HPV bila suatu saat terpapar.',
                    ],
                    2 => [
                        'question' => 'Persetujuan siapakah yang penting bagi remaja sekolah sebelum mengikuti vaksinasi HPV?',
                        'options' => [
                            'Orang asing di internet',
                            'Orang tua (ayah dan ibu)',
                            'Penjual makanan di luar sekolah',
                            'Teman yang belum memahami materi kesehatan',
                        ],
                        'correct_index' => 1,
                        'explanation' => 'Remaja usia sekolah membutuhkan persetujuan serta dukungan orang tua untuk mendapatkan vaksinasi HPV.',
                    ],
                    3 => [
                        'question' => 'Apa contoh sikap yang menunjukkan keyakinan diri (self-efficacy) tinggi dalam pencegahan kanker serviks?',
                        'options' => [
                            'Menghindari diskusi kesehatan karena takut bertanya',
                            'Langsung menyerah saat teman mengecilkan hati',
                            'Yakin mampu menjaga diri, mau berkonsultasi, dan berani mengikuti vaksinasi HPV sesuai anjuran',
                            'Menolak semua informasi dari tenaga kesehatan',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Keyakinan diri tinggi tercermin dari rasa percaya mampu menjaga diri dan berani melakukan langkah pencegahan seperti vaksinasi.',
                    ],
                ],
            ],
            5 => [
                'title' => 'Skrining dan Pola Hidup Sehat',
                'description' => 'Terapkan gaya hidup sehat setiap hari, pahami pemeriksaan skrining saat dewasa, dan ketahui kapan perlu ke tenaga kesehatan.',
                'cards' => [
                    1 => [
                        'title' => 'Pola Hidup Sehat sebagai Perisai',
                        'body' => 'Meski sudah divaksin, pola hidup sehat tetap menjadi perisai penting. Konsumsi buah dan sayur bergizi seimbang, olahraga teratur, tidur cukup, jaga kebersihan organ reproduksi, dan jauhi rokok agar imunitas tetap prima.',
                        'key_points' => [
                            'Gizi seimbang, olahraga, dan istirahat cukup menjaga daya tahan tubuh.',
                            'Vaksinasi dan pola hidup sehat saling melengkapi.',
                        ],
                    ],
                    2 => [
                        'title' => 'Mengenal Skrining Dini Saat Dewasa',
                        'body' => 'Skrining adalah pemeriksaan ke tenaga kesehatan-seperti tes IVA atau Pap smear yang dilakukan saat dewasa sesuai anjuran medis-untuk mendeteksi perubahan sel serviks lebih awal sebelum berkembang menjadi kanker.',
                        'key_points' => [
                            'Skrining dini bertujuan menemukan kelainan sel sejak tahap paling awal.',
                            'Deteksi lebih cepat memberi peluang penanganan yang jauh lebih baik.',
                        ],
                    ],
                    3 => [
                        'title' => 'Kapan Perlu ke Tenaga Kesehatan?',
                        'body' => 'Jangan malu berkonsultasi ke dokter, bidan, atau puskesmas apabila ada keluhan kesehatan reproduksi yang tidak biasa, saat merencanakan jadwal vaksinasi HPV, atau ketika membutuhkan jawaban atas pertanyaan kesehatan.',
                        'key_points' => [
                            'Segera periksa bila ada keluhan kesehatan reproduksi yang mengganggu.',
                            'Tenaga kesehatan siap membantu remaja dengan informasi yang ramah dan aman.',
                        ],
                    ],
                ],
                'questions' => [
                    1 => [
                        'question' => 'Setelah seseorang menerima vaksinasi HPV, apa yang tetap perlu dilakukan?',
                        'options' => [
                            'Berhenti makan buah dan sayur',
                            'Mulai merokok karena merasa sudah kebal',
                            'Tetap menjaga pola hidup sehat, gizi seimbang, kebersihan diri, dan bebas rokok',
                            'Tidak perlu lagi peduli pada kesehatan tubuh',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Vaksinasi perlu tetap didampingi gaya hidup sehat agar daya tahan tubuh bekerja optimal.',
                    ],
                    2 => [
                        'question' => 'Apa tujuan pemeriksaan skrining dini (seperti IVA atau Pap smear) yang dilakukan saat dewasa?',
                        'options' => [
                            'Menemukan perubahan sel lebih awal sebelum berkembang lebih jauh',
                            'Menularkan virus HPV kepada orang lain',
                            'Menggantikan kebiasaan cuci tangan',
                            'Menunda penanganan sampai gejala menjadi berat',
                        ],
                        'correct_index' => 0,
                        'explanation' => 'Skrining mendeteksi perubahan sel serviks sedini mungkin sehingga dapat ditangani dengan cepat.',
                    ],
                    3 => [
                        'question' => 'Apa tindakan paling tepat jika remaja memiliki pertanyaan atau keluhan seputar kesehatan reproduksi?',
                        'options' => [
                            'Membiarkannya dan malu bertanya selamanya',
                            'Mempercayai kabar burung tanpa bukti',
                            'Bertanya kepada guru pembimbing atau memeriksakan diri ke dokter/puskesmas bersama orang tua',
                            'Mengobati sendiri dengan informasi tidak jelas',
                        ],
                        'correct_index' => 2,
                        'explanation' => 'Berkonsultasi dengan tenaga kesehatan bersama orang tua atau guru memastikan remaja mendapat penanganan dan jawaban yang tepat.',
                    ],
                ],
            ],
        ];

        foreach ($modulesData as $moduleNumber => $data) {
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
        // TTS kini menjadi kuis di akhir setiap modul: 20 kata resmi dibagi 4 kata
        // per modul. Setiap papan divalidasi CrosswordLayout saat seeder dijalankan.
        $byModule = [
            1 => [
                ['mendatar', 'SERVIKS', 0, 0, 'Nama lain leher rahim, bagian tubuh perempuan yang bisa terkena kanker ini'],
                ['menurun', 'RAHIM', 0, 2, 'Kanker serviks tumbuh di leher ...'],
                ['menurun', 'KANKER', 0, 5, 'Penyakit serius karena sel tubuh tumbuh tidak normal dan tidak terkendali'],
                ['mendatar', 'INFEKSI', 2, 4, 'Kondisi saat virus atau kuman masuk dan menetap di dalam tubuh'],
            ],
            2 => [
                ['mendatar', 'PENCEGAHAN', 0, 0, 'Usaha supaya penyakit tidak datang'],
                ['menurun', 'GURU', 0, 5, 'Orang yang mengajar di sekolah dan bisa memberi saran kesehatan'],
                ['menurun', 'HPV', 0, 7, 'Nama virus yang menjadi penyebab utama kanker serviks (3 huruf)'],
                ['mendatar', 'DOKTER', 2, 0, 'Tenaga kesehatan yang bisa kamu tanya tentang vaksin'],
            ],
            3 => [
                ['mendatar', 'ROKOK', 0, 0, 'Barang berbahaya yang membuat tubuh lemah melawan virus; jauhi ya!'],
                ['menurun', 'KEKEBALAN', 0, 2, 'Daya tahan tubuh untuk melawan penyakit'],
                ['menurun', 'KEYAKINAN', 0, 4, 'Rasa percaya bahwa kamu mampu melakukan sesuatu'],
                ['mendatar', 'SEHAT', 3, 1, 'Biasakan hidup ... untuk mencegah kanker serviks'],
            ],
            4 => [
                ['mendatar', 'PASANGAN', 0, 0, 'Sering berganti-ganti ... saat dewasa membuat risiko tertular HPV lebih besar'],
                ['menurun', 'SKRINING', 0, 2, 'Pemeriksaan ke tenaga kesehatan untuk mengecek lebih awal, dilakukan saat dewasa'],
                ['mendatar', 'REMAJA', 2, 2, 'Sebutan untuk anak seusia kamu, yang penting belajar mencegah kanker serviks'],
                ['mendatar', 'INFORMASI', 4, 1, 'Carilah ... yang benar dari sumber yang bisa dipercaya'],
            ],
            5 => [
                ['mendatar', 'TEMAN', 0, 0, 'Pilihlah ... bergaul yang baik agar kamu terhindar dari perilaku berisiko'],
                ['menurun', 'EDUKASI', 0, 1, 'Kegiatan belajar tentang kesehatan, seperti yang sedang kamu ikuti sekarang'],
                ['menurun', 'ORANGTUA', 1, 5, 'Ayah dan ibu, yang perlu setuju agar kamu bisa divaksin'],
                ['mendatar', 'VAKSIN', 4, 0, 'Suntikan untuk melindungi tubuh dari virus HPV'],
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
            1 => 'Kanker serviks tumbuh di leher rahim dan sebagian besar dipicu oleh infeksi virus HPV yang menetap, sehingga pencegahan sejak usia remaja sangat penting.',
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
}
