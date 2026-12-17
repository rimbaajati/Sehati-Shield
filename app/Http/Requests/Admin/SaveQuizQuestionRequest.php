<?php

namespace App\Http\Requests\Admin;

use App\Models\Module;
use App\Models\QuizQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveQuizQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $rawOptions = $this->input('options');
        $options = is_array($rawOptions)
            ? array_values(array_map(static fn (mixed $opt): string => trim((string) $opt), $rawOptions))
            : [];

        $this->merge([
            'question' => trim((string) $this->input('question', '')),
            'options' => $options,
            'explanation' => trim((string) $this->input('explanation', '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var QuizQuestion|null $question */
        $question = $this->route('question');
        /** @var Module|null $module */
        $module = $this->route('module');
        $moduleId = $question !== null ? $question->module_id : $module?->id;

        return [
            'question_number' => [
                'required',
                'integer',
                'min:1',
                'max:50',
                Rule::unique('quiz_questions', 'question_number')
                    ->where('module_id', $moduleId)
                    ->ignore($question?->id),
            ],
            'question' => ['required', 'string', 'max:2000'],
            'options' => ['required', 'array', 'min:2', 'max:6'],
            'options.*' => ['required', 'string', 'max:500'],
            'correct_index' => ['required', 'integer', 'min:0'],
            'explanation' => ['required', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var list<string> $options */
            $options = $this->input('options', []);
            $correctIndex = (int) $this->input('correct_index', -1);

            if ($correctIndex >= count($options)) {
                $validator->errors()->add('correct_index', 'Indeks jawaban benar melebihi jumlah pilihan.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'question_number.required' => 'Nomor soal wajib diisi.',
            'question_number.unique' => 'Nomor soal sudah ada di modul ini.',
            'question.required' => 'Pertanyaan wajib diisi.',
            'options.required' => 'Pilihan jawaban wajib diisi.',
            'options.*.required' => 'Semua teks pilihan jawaban wajib diisi.',
            'explanation.required' => 'Penjelasan jawaban wajib diisi.',
        ];
    }
}
