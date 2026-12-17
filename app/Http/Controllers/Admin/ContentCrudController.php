<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveAssessmentItemRequest;
use App\Http\Requests\Admin\SaveCrosswordFactRequest;
use App\Http\Requests\Admin\SaveCrosswordWordRequest;
use App\Http\Requests\Admin\SaveModuleCardRequest;
use App\Http\Requests\Admin\SaveModuleRequest;
use App\Http\Requests\Admin\SaveQuizQuestionRequest;
use App\Models\AssessmentAnswer;
use App\Models\AssessmentItem;
use App\Models\CrosswordFact;
use App\Models\CrosswordWord;
use App\Models\Module;
use App\Models\ModuleCard;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\Setting;
use App\Services\Admin\AuditLogger;
use App\Services\CrosswordLayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Pengelolaan CRUD konten belajar, kuis, TTS, dan butir kuesioner oleh admin.
 */
class ContentCrudController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    public function storeModule(SaveModuleRequest $request): RedirectResponse
    {
        $module = Module::query()->create($request->validated());

        $this->auditLogger->record('content.module.create', $module, [
            'module_number' => $module->module_number,
            'title' => $module->title,
        ]);

        return back()->with('status', "Modul {$module->module_number} berhasil ditambahkan.");
    }

    public function updateModule(SaveModuleRequest $request, Module $module): RedirectResponse
    {
        $data = $request->validated();

        if ((int) $data['module_number'] !== $module->module_number && $this->moduleHasProgress($module->module_number)) {
            throw ValidationException::withMessages([
                'module_number' => 'Nomor modul tidak dapat diubah karena sudah memiliki progres peserta.',
            ]);
        }

        $module->update($data);

        $this->auditLogger->record('content.module.update', $module, [
            'module_number' => $module->module_number,
            'title' => $module->title,
        ]);

        return back()->with('status', "Modul {$module->module_number} berhasil diperbarui.");
    }

    public function destroyModule(Module $module): RedirectResponse
    {
        if ($this->moduleHasProgress($module->module_number)) {
            throw ValidationException::withMessages([
                'deletion' => "Modul {$module->module_number} sudah memiliki progres peserta sehingga tidak dapat dihapus.",
            ]);
        }

        $moduleNumber = $module->module_number;
        $title = $module->title;
        $module->delete();

        $this->auditLogger->record('content.module.delete', null, [
            'module_number' => $moduleNumber,
            'title' => $title,
        ]);

        return redirect()->route('admin.content.modules.index')
            ->with('status', "Modul {$moduleNumber} berhasil dihapus.");
    }

    public function storeCard(SaveModuleCardRequest $request, Module $module): RedirectResponse
    {
        $card = $module->cards()->create($request->validated());

        $this->auditLogger->record('content.card.create', $card, [
            'module_number' => $module->module_number,
            'card_number' => $card->card_number,
        ]);

        return back()->with('status', "Kartu {$card->card_number} berhasil ditambahkan.");
    }

    public function updateCard(SaveModuleCardRequest $request, ModuleCard $card): RedirectResponse
    {
        $card->update($request->validated());

        $this->auditLogger->record('content.card.update', $card, [
            'module_id' => $card->module_id,
            'card_number' => $card->card_number,
        ]);

        return back()->with('status', "Kartu {$card->card_number} berhasil diperbarui.");
    }

    public function destroyCard(ModuleCard $card): RedirectResponse
    {
        $cardNumber = $card->card_number;
        $moduleId = $card->module_id;
        $card->delete();

        $this->auditLogger->record('content.card.delete', null, [
            'module_id' => $moduleId,
            'card_number' => $cardNumber,
        ]);

        return back()->with('status', "Kartu {$cardNumber} berhasil dihapus.");
    }

    public function storeQuizQuestion(SaveQuizQuestionRequest $request, Module $module): RedirectResponse
    {
        $question = $module->quizQuestions()->create($request->validated());

        $this->auditLogger->record('content.quiz.create', $question, [
            'module_number' => $module->module_number,
            'question_number' => $question->question_number,
        ]);

        return back()->with('status', "Soal kuis #{$question->question_number} berhasil ditambahkan.");
    }

    public function updateQuizQuestion(SaveQuizQuestionRequest $request, QuizQuestion $question): RedirectResponse
    {
        $question->update($request->validated());

        $this->auditLogger->record('content.quiz.update', $question, [
            'module_id' => $question->module_id,
            'question_number' => $question->question_number,
        ]);

        return back()->with('status', "Soal kuis #{$question->question_number} berhasil diperbarui.");
    }

    public function destroyQuizQuestion(QuizQuestion $question): RedirectResponse
    {
        $number = $question->question_number;
        $moduleId = $question->module_id;
        $question->delete();

        $this->auditLogger->record('content.quiz.delete', null, [
            'module_id' => $moduleId,
            'question_number' => $number,
        ]);

        return back()->with('status', "Soal kuis #{$number} berhasil dihapus.");
    }

    public function storeAssessmentItem(SaveAssessmentItemRequest $request): RedirectResponse
    {
        $first = AssessmentItem::query()->first();
        $defaultScale = AssessmentItem::defaultScale();

        $item = AssessmentItem::query()->create([
            ...$request->validated(),
            'scale_min' => $first !== null ? $first->scale_min : $defaultScale['min'],
            'scale_max' => $first !== null ? $first->scale_max : $defaultScale['max'],
            'scale_labels' => $first !== null ? $first->scale_labels : $defaultScale['labels'],
        ]);

        $this->auditLogger->record('content.instrument.create', $item, [
            'item_number' => $item->item_number,
            'is_reverse' => $item->is_reverse,
        ]);

        return back()->with('status', "Butir kuesioner #{$item->item_number} berhasil ditambahkan.");
    }

    public function updateAssessmentItem(SaveAssessmentItemRequest $request, AssessmentItem $item): RedirectResponse
    {
        $data = $request->validated();

        if ((int) $data['item_number'] !== $item->item_number
            && AssessmentAnswer::query()->where('item_number', $item->item_number)->exists()
        ) {
            throw ValidationException::withMessages([
                'item_number' => "Nomor butir #{$item->item_number} tidak dapat diubah karena sudah memiliki jawaban peserta.",
            ]);
        }

        $item->update($data);

        $this->auditLogger->record('content.instrument.update', $item, [
            'item_number' => $item->item_number,
            'is_reverse' => $item->is_reverse,
        ]);

        return back()->with('status', "Butir kuesioner #{$item->item_number} berhasil diperbarui.");
    }

    public function destroyAssessmentItem(AssessmentItem $item): RedirectResponse
    {
        if (AssessmentAnswer::query()->where('item_number', $item->item_number)->exists()) {
            throw ValidationException::withMessages([
                'deletion' => "Butir #{$item->item_number} sudah memiliki jawaban peserta sehingga tidak dapat dihapus.",
            ]);
        }

        $itemNumber = $item->item_number;
        $item->delete();

        $this->auditLogger->record('content.instrument.delete', null, [
            'item_number' => $itemNumber,
        ]);

        return back()->with('status', "Butir kuesioner #{$itemNumber} berhasil dihapus.");
    }

    public function updateInstrumentVersion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'instrument_version' => ['required', 'string', 'min:2', 'max:64'],
        ], [
            'instrument_version.required' => 'Versi instrumen wajib diisi.',
        ]);

        $version = trim((string) $validated['instrument_version']);
        Setting::put(Setting::KEY_INSTRUMENT_VERSION, $version, 'string', $request->user()?->id);

        $this->auditLogger->record('content.instrument.version', null, [
            'instrument_version' => $version,
        ]);

        return back()->with('status', "Versi instrumen diperbarui ke {$version}.");
    }

    public function storeCrosswordWord(SaveCrosswordWordRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $moduleNumber = (int) $data['module_number'];

        $existing = $this->moduleRawWords($moduleNumber);
        $existing[] = $this->toRawWord($data);

        $this->syncCrosswordModule($moduleNumber, $existing);

        $this->auditLogger->record('content.tts_word.create', null, [
            'module_number' => $moduleNumber,
            'answer' => $data['answer'],
            'direction' => $data['direction'],
        ]);

        return back()->with('status', "Kata TTS {$data['answer']} berhasil ditambahkan ke Modul {$moduleNumber}.");
    }

    public function updateCrosswordWord(SaveCrosswordWordRequest $request, CrosswordWord $word): RedirectResponse
    {
        $data = $request->validated();
        $oldModule = $word->module_number;
        $newModule = (int) $data['module_number'];

        if ($oldModule === $newModule) {
            $candidate = $this->moduleRawWords($newModule, excludeId: $word->id);
            $candidate[] = $this->toRawWord($data);
            $this->syncCrosswordModule($newModule, $candidate);
        } else {
            $oldCandidate = $this->moduleRawWords($oldModule, excludeId: $word->id);
            $newCandidate = $this->moduleRawWords($newModule);
            $newCandidate[] = $this->toRawWord($data);

            DB::transaction(function () use ($oldModule, $oldCandidate, $newModule, $newCandidate): void {
                $this->syncCrosswordModule($newModule, $newCandidate);
                $this->syncCrosswordModule($oldModule, $oldCandidate);
            });
        }

        $this->auditLogger->record('content.tts_word.update', null, [
            'module_number' => $newModule,
            'answer' => $data['answer'],
        ]);

        return back()->with('status', "Kata TTS {$data['answer']} berhasil diperbarui.");
    }

    public function destroyCrosswordWord(CrosswordWord $word): RedirectResponse
    {
        $moduleNumber = $word->module_number;
        $answer = $word->answer;
        $candidate = $this->moduleRawWords($moduleNumber, excludeId: $word->id);

        $this->syncCrosswordModule($moduleNumber, $candidate);

        $this->auditLogger->record('content.tts_word.delete', null, [
            'module_number' => $moduleNumber,
            'answer' => $answer,
        ]);

        return back()->with('status', "Kata TTS {$answer} berhasil dihapus.");
    }

    public function storeCrosswordFact(SaveCrosswordFactRequest $request): RedirectResponse
    {
        $fact = CrosswordFact::query()->create($request->validated());

        $this->auditLogger->record('content.tts_fact.create', $fact, [
            'urutan' => $fact->urutan,
        ]);

        return back()->with('status', "Kartu fakta #{$fact->urutan} berhasil ditambahkan.");
    }

    public function updateCrosswordFact(SaveCrosswordFactRequest $request, CrosswordFact $fact): RedirectResponse
    {
        $fact->update($request->validated());

        $this->auditLogger->record('content.tts_fact.update', $fact, [
            'urutan' => $fact->urutan,
        ]);

        return back()->with('status', "Kartu fakta #{$fact->urutan} berhasil diperbarui.");
    }

    public function destroyCrosswordFact(CrosswordFact $fact): RedirectResponse
    {
        $urutan = $fact->urutan;
        $fact->delete();

        $this->auditLogger->record('content.tts_fact.delete', null, [
            'urutan' => $urutan,
        ]);

        return back()->with('status', "Kartu fakta #{$urutan} berhasil dihapus.");
    }

    private function moduleHasProgress(int $moduleNumber): bool
    {
        return ModuleProgress::query()->where('module_number', $moduleNumber)->exists()
            || QuizAttempt::query()->where('module_number', $moduleNumber)->exists();
    }

    /**
     * @return list<array{direction: string, answer: string, row: int|null, col: int|null, clue: string}>
     */
    private function moduleRawWords(int $moduleNumber, ?int $excludeId = null): array
    {
        return array_values(
            CrosswordWord::query()
                ->where('module_number', $moduleNumber)
                ->when($excludeId !== null, fn ($q) => $q->whereKeyNot($excludeId))
                ->orderBy('number')
                ->get()
                ->map(fn (CrosswordWord $w): array => [
                    'direction' => $w->direction,
                    'answer' => $w->answer,
                    'row' => $w->row,
                    'col' => $w->col,
                    'clue' => $w->clue,
                ])
                ->all(),
        );
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{direction: string, answer: string, row: int, col: int, clue: string}
     */
    private function toRawWord(array $data): array
    {
        return [
            'direction' => (string) $data['direction'],
            'answer' => (string) $data['answer'],
            'row' => (int) $data['row'],
            'col' => (int) $data['col'],
            'clue' => (string) $data['clue'],
        ];
    }

    /**
     * @param  list<array{direction: string, answer: string, row: int|null, col: int|null, clue: string}>  $candidateWords
     */
    private function syncCrosswordModule(int $moduleNumber, array $candidateWords): void
    {
        if ($candidateWords === []) {
            CrosswordWord::query()->where('module_number', $moduleNumber)->delete();

            return;
        }

        try {
            $layout = CrosswordLayout::fromWords($candidateWords);
        } catch (Throwable $e) {
            throw ValidationException::withMessages([
                'answer' => 'Susunan TTS tidak valid: '.$e->getMessage(),
            ]);
        }

        DB::transaction(function () use ($moduleNumber, $layout): void {
            CrosswordWord::query()->where('module_number', $moduleNumber)->delete();

            foreach ($layout->wordsWithAnswers() as $word) {
                CrosswordWord::query()->create([
                    'module_number' => $moduleNumber,
                    'number' => $word['number'],
                    'direction' => $word['direction'],
                    'answer' => $word['answer'],
                    'clue' => $word['clue'],
                    'row' => $word['row'],
                    'col' => $word['col'],
                ]);
            }
        });
    }
}
