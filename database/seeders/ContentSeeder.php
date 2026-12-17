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
        $themes = [
            1 => 'Mengenal serviks dan kanker serviks',
            2 => 'HPV: apa itu dan bagaimana penularannya',
            3 => 'Faktor risiko, mitos, dan fakta',
            4 => 'Vaksinasi HPV',
            5 => 'Skrining dan pola hidup sehat; kapan perlu ke tenaga kesehatan',
        ];

        foreach ($themes as $moduleNumber => $theme) {
            $module = Module::updateOrCreate(
                ['module_number' => $moduleNumber],
                [
                    'title' => "[PLACEHOLDER] {$theme}",
                    'description' => "[PLACEHOLDER] Ringkasan modul {$moduleNumber} menunggu materi final dari peninjau.",
                    'estimated_minutes' => 5,
                ],
            );

            for ($cardNumber = 1; $cardNumber <= 3; $cardNumber++) {
                ModuleCard::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'card_number' => $cardNumber,
                    ],
                    [
                        'title' => "[PLACEHOLDER] Modul {$moduleNumber} - Kartu {$cardNumber}",
                        'body' => "[PLACEHOLDER] Konten kartu {$cardNumber} untuk tema \"{$theme}\" menunggu tinjauan pihak berwenang.",
                        'key_points' => [
                            "[PLACEHOLDER] Poin kunci {$cardNumber}.1",
                            "[PLACEHOLDER] Poin kunci {$cardNumber}.2",
                        ],
                    ],
                );
            }

            for ($questionNumber = 1; $questionNumber <= 3; $questionNumber++) {
                QuizQuestion::updateOrCreate(
                    [
                        'module_id' => $module->id,
                        'question_number' => $questionNumber,
                    ],
                    [
                        'question' => "[PLACEHOLDER] Soal kuis {$questionNumber} untuk modul {$moduleNumber} ({$theme})?",
                        'options' => [
                            "[PLACEHOLDER] Pilihan A (modul {$moduleNumber}, soal {$questionNumber})",
                            "[PLACEHOLDER] Pilihan B (modul {$moduleNumber}, soal {$questionNumber})",
                            "[PLACEHOLDER] Pilihan C (modul {$moduleNumber}, soal {$questionNumber})",
                            "[PLACEHOLDER] Pilihan D (modul {$moduleNumber}, soal {$questionNumber})",
                        ],
                        'correct_index' => 0,
                        'explanation' => "[PLACEHOLDER] Penjelasan jawaban soal {$questionNumber} modul {$moduleNumber} menunggu tinjauan konten.",
                    ],
                );
            }
        }
    }

    private function seedAssessmentItems(): void
    {
        $scale = AssessmentItem::defaultScale();

        // Kuesioner Self-Efficacy Remaja (Lismidiati et al., 2022) — 23 pernyataan favorable (STS=1 .. SS=5)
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
