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
        // Sumber resmi: Kuesioner Crossword Puzzle Pencegahan Kanker Serviks pada Remaja (20 soal).
        // Susunan grid 17 baris x 15 kolom divalidasi otomatis melalui CrosswordLayout.
        $rawWords = [
            [
                'direction' => 'mendatar',
                'answer' => 'PENCEGAHAN',
                'row' => 4,
                'col' => 0,
                'clue' => 'Usaha supaya penyakit tidak datang',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'HPV',
                'row' => 3,
                'col' => 0,
                'clue' => 'Nama virus yang menjadi penyebab utama kanker serviks (3 huruf)',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'SEHAT',
                'row' => 3,
                'col' => 4,
                'clue' => 'Biasakan hidup ... untuk mencegah kanker serviks',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'KEYAKINAN',
                'row' => 1,
                'col' => 6,
                'clue' => 'Rasa percaya bahwa kamu mampu melakukan sesuatu',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'RAHIM',
                'row' => 6,
                'col' => 3,
                'clue' => 'Kanker serviks tumbuh di leher ...',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'PASANGAN',
                'row' => 0,
                'col' => 9,
                'clue' => 'Sering berganti-ganti ... saat dewasa membuat risiko tertular HPV lebih besar',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'SKRINING',
                'row' => 9,
                'col' => 0,
                'clue' => 'Pemeriksaan ke tenaga kesehatan untuk mengecek lebih awal, dilakukan saat dewasa',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'SERVIKS',
                'row' => 1,
                'col' => 1,
                'clue' => 'Nama lain leher rahim, bagian tubuh perempuan yang bisa terkena kanker ini',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'TEMAN',
                'row' => 0,
                'col' => 2,
                'clue' => 'Pilihlah ... bergaul yang baik agar kamu terhindar dari perilaku berisiko',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'GURU',
                'row' => 9,
                'col' => 7,
                'clue' => 'Orang yang mengajar di sekolah dan bisa memberi saran kesehatan',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'KANKER',
                'row' => 11,
                'col' => 2,
                'clue' => 'Penyakit serius karena sel tubuh tumbuh tidak normal dan tidak terkendali',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'ROKOK',
                'row' => 9,
                'col' => 2,
                'clue' => 'Barang berbahaya yang membuat tubuh lemah melawan virus; jauhi ya!',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'DOKTER',
                'row' => 13,
                'col' => 0,
                'clue' => 'Tenaga kesehatan yang bisa kamu tanya tentang vaksin',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'INFEKSI',
                'row' => 7,
                'col' => 8,
                'clue' => 'Kondisi saat virus atau kuman masuk dan menetap di dalam tubuh',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'KEKEBALAN',
                'row' => 5,
                'col' => 12,
                'clue' => 'Daya tahan tubuh untuk melawan penyakit',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'REMAJA',
                'row' => 10,
                'col' => 9,
                'clue' => 'Sebutan untuk anak seusia kamu, yang penting belajar mencegah kanker serviks',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'EDUKASI',
                'row' => 1,
                'col' => 14,
                'clue' => 'Kegiatan belajar tentang kesehatan, seperti yang sedang kamu ikuti sekarang',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'VAKSIN',
                'row' => 9,
                'col' => 14,
                'clue' => 'Suntikan untuk melindungi tubuh dari virus HPV',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'ORANGTUA',
                'row' => 9,
                'col' => 9,
                'clue' => 'Ayah dan ibu, yang perlu setuju agar kamu bisa divaksin',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'INFORMASI',
                'row' => 16,
                'col' => 3,
                'clue' => 'Carilah ... yang benar dari sumber yang bisa dipercaya',
            ],
        ];

        $layout = CrosswordLayout::fromWords($rawWords);

        CrosswordWord::query()->delete();

        foreach ($layout->wordsWithAnswers() as $word) {
            CrosswordWord::create([
                'number' => $word['number'],
                'direction' => $word['direction'],
                'answer' => $word['answer'],
                'clue' => $word['clue'],
                'row' => $word['row'],
                'col' => $word['col'],
            ]);
        }
    }

    private function seedCrosswordFacts(): void
    {
        $facts = [
            1 => '[PLACEHOLDER] Kartu penjelasan edukatif 1 tentang hubungan virus dan kesehatan leher rahim menunggu tinjauan konten final.',
            2 => '[PLACEHOLDER] Kartu penjelasan edukatif 2 tentang pencegahan melalui vaksinasi dan kebiasaan higienis menunggu tinjauan konten final.',
            3 => '[PLACEHOLDER] Kartu penjelasan edukatif 3 tentang pentingnya skrining dini dan nutrisi seimbang menunggu tinjauan konten final.',
        ];

        foreach ($facts as $urutan => $teks) {
            CrosswordFact::updateOrCreate(
                ['urutan' => $urutan],
                ['teks' => $teks],
            );
        }
    }
}
