<?php

namespace Database\Seeders;

use App\Models\AssessmentItem;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedModules();
        $this->seedAssessmentItems();
        $this->seedCrosswordWords();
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
        $scaleLabels = [
            'Sangat tidak yakin',
            'Tidak yakin',
            'Ragu-ragu',
            'Yakin',
            'Sangat yakin',
        ];

        for ($itemNumber = 1; $itemNumber <= 3; $itemNumber++) {
            AssessmentItem::updateOrCreate(
                ['item_number' => $itemNumber],
                [
                    'statement' => "[BUTIR PLACEHOLDER {$itemNumber}]",
                    'scale_min' => 1,
                    'scale_max' => 5,
                    'scale_labels' => $scaleLabels,
                ],
            );
        }
    }

    private function seedCrosswordWords(): void
    {
        // Sumber: PRD bagian 10.1. Posisi baris dan kolom tetap NULL sampai tahap penyusunan grid TTS.
        $words = [
            [
                'number' => 1,
                'direction' => 'mendatar',
                'answer' => 'VIRUS',
                'clue' => 'Mikroorganisme penyebab utama kanker serviks (HPV)',
            ],
            [
                'number' => 2,
                'direction' => 'mendatar',
                'answer' => 'VAKSIN',
                'clue' => 'Pencegahan utama infeksi HPV yang diberikan lewat suntikan',
            ],
            [
                'number' => 3,
                'direction' => 'mendatar',
                'answer' => 'HIGIENIS',
                'clue' => 'Menjaga kebersihan organ intim termasuk perilaku ini',
            ],
            [
                'number' => 4,
                'direction' => 'mendatar',
                'answer' => 'CEGAH',
                'clue' => 'Tindakan lebih baik daripada mengobati',
            ],
            [
                'number' => 5,
                'direction' => 'mendatar',
                'answer' => 'NUTRISI',
                'clue' => 'Asupan makanan bergizi yang menjaga daya tahan tubuh',
            ],
            [
                'number' => 6,
                'direction' => 'menurun',
                'answer' => 'SERVIKS',
                'clue' => 'Nama lain leher rahim, bagian yang diserang kanker',
            ],
            [
                'number' => 7,
                'direction' => 'menurun',
                'answer' => 'KANKER',
                'clue' => 'Penyakit akibat sel tumbuh tidak terkendali',
            ],
        ];

        foreach ($words as $word) {
            CrosswordWord::updateOrCreate(
                [
                    'number' => $word['number'],
                    'direction' => $word['direction'],
                ],
                [
                    'answer' => $word['answer'],
                    'clue' => $word['clue'],
                    'row' => null,
                    'col' => null,
                ],
            );
        }
    }
}
