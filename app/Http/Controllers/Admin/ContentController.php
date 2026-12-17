<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\Setting;
use App\Services\CrosswordLayout;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Halaman konten panel admin (Fase A: hanya-baca).
 * Admin boleh melihat kunci jawaban karena ia pengelola konten, bukan peserta.
 */
class ContentController extends Controller
{
    public function modules(): Response
    {
        $modules = Module::query()
            ->withCount(['cards', 'quizQuestions'])
            ->orderBy('module_number')
            ->get()
            ->map(fn (Module $module) => [
                'id' => $module->id,
                'module_number' => $module->module_number,
                'title' => $module->title,
                'description' => $module->description,
                'estimated_minutes' => $module->estimated_minutes,
                'jumlah_kartu' => $module->cards_count,
                'jumlah_soal' => $module->quiz_questions_count,
                'placeholder' => $this->isPlaceholder($module->title).$this->isPlaceholder($module->description) > 0,
            ]);

        return Inertia::render('Admin/Content/Modules/Index', [
            'modules' => $modules,
        ]);
    }

    public function module(Request $request, Module $module): Response
    {
        $module->load(['cards', 'quizQuestions']);

        return Inertia::render('Admin/Content/Modules/Show', [
            'module' => [
                'id' => $module->id,
                'module_number' => $module->module_number,
                'title' => $module->title,
                'description' => $module->description,
                'estimated_minutes' => $module->estimated_minutes,
            ],
            'cards' => $module->cards->map(fn ($card) => [
                'id' => $card->id,
                'card_number' => $card->card_number,
                'title' => $card->title,
                'body' => $card->body,
                'key_points' => $card->key_points ?? [],
                'placeholder' => str_contains($card->title.$card->body, 'PLACEHOLDER'),
            ])->all(),
            'questions' => $module->quizQuestions->map(fn ($question) => [
                'id' => $question->id,
                'question_number' => $question->question_number,
                'question' => $question->question,
                'options' => $question->options,
                'correct_index' => $question->correct_index,
                'explanation' => $question->explanation,
                'placeholder' => str_contains($question->question.$question->explanation, 'PLACEHOLDER'),
            ])->all(),
        ]);
    }

    public function quiz(): Response
    {
        $modules = Module::query()
            ->with('quizQuestions')
            ->orderBy('module_number')
            ->get()
            ->map(fn (Module $module) => [
                'id' => $module->id,
                'module_number' => $module->module_number,
                'title' => $module->title,
                'questions' => $module->quizQuestions->map(fn ($question) => [
                    'id' => $question->id,
                    'question_number' => $question->question_number,
                    'question' => $question->question,
                    'options' => $question->options,
                    'correct_index' => $question->correct_index,
                    'explanation' => $question->explanation,
                ])->all(),
            ]);

        return Inertia::render('Admin/Content/Quiz/Index', ['modules' => $modules]);
    }

    public function instruments(): Response
    {
        $items = AssessmentItem::query()->orderBy('item_number')->get();

        return Inertia::render('Admin/Content/Instruments/Index', [
            'items' => $items->map(fn (AssessmentItem $item) => [
                'id' => $item->id,
                'item_number' => $item->item_number,
                'statement' => $item->statement,
                'is_reverse' => $item->is_reverse,
                'scale_min' => $item->scale_min,
                'scale_max' => $item->scale_max,
                'placeholder' => str_contains($item->statement, 'PLACEHOLDER'),
            ])->all(),
            'scale' => $items->first() !== null
                ? [
                    'min' => $items->first()->scale_min,
                    'max' => $items->first()->scale_max,
                    'labels' => $items->first()->scale_labels,
                ]
                : AssessmentItem::defaultScale(),
            'instrumentVersion' => Setting::str(
                Setting::KEY_INSTRUMENT_VERSION,
                (string) config('sehati.instrument_version', 'lismidiati-2022-v1'),
            ),
            'hasResponses' => Assessment::query()->exists(),
            'threshold' => 72.9,
        ]);
    }

    public function tts(): Response
    {
        $words = CrosswordWord::query()->orderBy('module_number')->orderBy('number')->get();
        $facts = CrosswordFact::query()->orderBy('urutan')->get();

        $positions = $words->map(fn (CrosswordWord $word): array => [
            'number' => $word->number,
            'direction' => $word->direction,
            'answer' => $word->answer,
            'row' => $word->row,
            'col' => $word->col,
        ])->values()->all();

        return Inertia::render('Admin/Content/Tts/Index', [
            'words' => $words->map(fn (CrosswordWord $word) => [
                'id' => $word->id,
                'module_number' => $word->module_number,
                'number' => $word->number,
                'direction' => $word->direction,
                'answer' => $word->answer,
                'clue' => $word->clue,
                'row' => $word->row,
                'col' => $word->col,
                'placeholder' => str_contains($word->clue, 'PLACEHOLDER'),
            ])->all(),
            'facts' => $facts->map(fn (CrosswordFact $fact) => [
                'id' => $fact->id,
                'urutan' => $fact->urutan,
                'teks' => $fact->teks,
                'placeholder' => str_contains($fact->teks, 'PLACEHOLDER'),
            ])->all(),
            'layout' => $this->layoutSummary($positions),
        ]);
    }

    /**
     * Ringkasan papan: ukuran grid dan jumlah kata yang terpasang.
     *
     * @param  array<int, array{number: int, direction: string, answer: string, row: int|null, col: int|null}>  $words
     * @return array{rows: int, cols: int, terpasang: int, total: int, valid: bool}
     */
    private function layoutSummary(array $words): array
    {
        $rows = 0;
        $cols = 0;
        $placed = 0;

        foreach ($words as $word) {
            if ($word['row'] === null || $word['col'] === null) {
                continue;
            }

            $placed++;
            $length = mb_strlen($word['answer']);

            if ($word['direction'] === 'mendatar') {
                $rows = max($rows, $word['row'] + 1);
                $cols = max($cols, $word['col'] + $length);
            } else {
                $rows = max($rows, $word['row'] + $length);
                $cols = max($cols, $word['col'] + 1);
            }
        }

        return [
            'rows' => $rows,
            'cols' => $cols,
            'terpasang' => $placed,
            'total' => count($words),
            'valid' => $rows > 0 && $rows <= CrosswordLayout::MAX_ROWS && $cols <= CrosswordLayout::MAX_COLS,
        ];
    }

    private function isPlaceholder(?string $value): int
    {
        return $value !== null && str_contains($value, 'PLACEHOLDER') ? 1 : 0;
    }
}
