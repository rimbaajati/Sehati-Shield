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

        for ($itemNumber = 1; $itemNumber <= 3; $itemNumber++) {
            AssessmentItem::updateOrCreate(
                ['item_number' => $itemNumber],
                [
                    'statement' => "[BUTIR PLACEHOLDER {$itemNumber}]",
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
        // Sumber kata utama: PRD bagian 10.1 + 1 kata kandidat minimal (SKRINING)
        // agar seluruh kata saling berpotongan dan terhubung dalam batas <= 15 baris x 11 kolom.
        // Seluruh kata dan petunjuk tetap ditandai [PERLU TINJAUAN] di docs/KEPUTUSAN.md.
        $rawWords = [
            [
                'direction' => 'menurun',
                'answer' => 'SERVIKS',
                'row' => 0,
                'col' => 4,
                'clue' => 'Nama lain leher rahim, bagian yang diserang kanker',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'KANKER',
                'row' => 0,
                'col' => 6,
                'clue' => 'Penyakit akibat sel tumbuh tidak terkendali',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'CEGAH',
                'row' => 1,
                'col' => 3,
                'clue' => 'Tindakan lebih baik daripada mengobati',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'VAKSIN',
                'row' => 3,
                'col' => 4,
                'clue' => 'Pencegahan utama infeksi HPV yang diberikan lewat suntikan',
            ],
            [
                'direction' => 'menurun',
                'answer' => 'SKRINING',
                'row' => 4,
                'col' => 2,
                'clue' => 'Pemeriksaan kesehatan untuk mendeteksi kelainan leher rahim sejak dini',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'VIRUS',
                'row' => 6,
                'col' => 0,
                'clue' => 'Mikroorganisme penyebab utama kanker serviks (HPV)',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'NUTRISI',
                'row' => 8,
                'col' => 2,
                'clue' => 'Asupan makanan bergizi yang menjaga daya tahan tubuh',
            ],
            [
                'direction' => 'mendatar',
                'answer' => 'HIGIENIS',
                'row' => 11,
                'col' => 0,
                'clue' => 'Menjaga kebersihan organ intim termasuk perilaku ini',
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
