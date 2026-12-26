<?php

namespace App\Http\Requests\Admin;

use App\Models\MiniGameItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveMiniGameItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $gameType = $this->input('game_type');
        $requiresBool = in_array($gameType, [
            MiniGameItem::TYPE_MYTH_FACT,
            MiniGameItem::TYPE_HEALTHY_SHIELD,
        ], true);

        return [
            'game_type' => ['required', Rule::in(MiniGameItem::TYPES)],
            'sort_order' => ['required', 'integer', 'min:1', 'max:500'],
            'prompt' => ['required', 'string', 'max:500'],
            'answer_bool' => [$requiresBool ? 'required' : 'nullable', 'boolean'],
            'secondary_text' => ['required', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'game_type.required' => 'Jenis mini-game wajib dipilih.',
            'game_type.in' => 'Jenis mini-game tidak dikenal.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'prompt.required' => 'Teks pertanyaan atau istilah wajib diisi.',
            'answer_bool.required' => 'Kunci jawaban (Fakta/Mitos atau Perisai/Risiko) wajib dipilih.',
            'secondary_text.required' => 'Teks penjelasan atau arti istilah wajib diisi.',
        ];
    }
}
