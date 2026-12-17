<?php

namespace App\Services\Admin;

use App\Models\Assessment;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\CrosswordService;
use Illuminate\Support\Collection;

/**
 * Generator CSV panel admin. Seluruh berkas memakai kode peserta anonim (P-0001),
 * tidak pernah memuat username, nickname, nama kelas, atau kode kelas (PRD D-03).
 */
class ExportService
{
    public const TYPES = ['peserta', 'responden', 'butir', 'kuis', 'tts', 'rekap-kelas'];

    public function __construct(
        private readonly AdminMetricsService $metrics,
        private readonly CrosswordService $crosswordService,
    ) {}

    public static function anonymizedCode(int $userId): string
    {
        return 'P-'.str_pad((string) $userId, 4, '0', STR_PAD_LEFT);
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function build(string $type, array $filters = []): array
    {
        return match ($type) {
            'peserta' => $this->peserta($filters),
            'responden' => $this->responden($filters),
            'butir' => $this->butir($filters),
            'kuis' => $this->kuis($filters),
            'tts' => $this->tts($filters),
            'rekap-kelas' => $this->rekapKelas($filters),
            default => throw new \InvalidArgumentException("Jenis ekspor tidak dikenal: {$type}"),
        };
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function peserta(array $filters = []): array
    {
        $users = $this->participants($filters);

        $assessments = Assessment::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->get()
            ->groupBy(fn (Assessment $a) => $a->user_id.'|'.$a->type);

        $modules = ModuleProgress::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->where('status', 'completed')
            ->get()
            ->groupBy('user_id');

        $crossword = GameProgress::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->where('game_type', 'crossword')
            ->get()
            ->keyBy('user_id');

        $rows = [];

        foreach ($users as $user) {
            $pre = $assessments->get($user->id.'|pre')?->first();
            $post = $assessments->get($user->id.'|post')?->first();

            $preScore = $pre !== null && $pre->status === 'submitted' ? $pre->total_score : null;
            $postScore = $post !== null && $post->status === 'submitted' ? $post->total_score : null;

            $rows[] = [
                self::anonymizedCode((int) $user->id),
                $user->schoolClass?->name,
                $user->hasRecordedConsent() ? 1 : 0,
                $user->latestConsent?->text_version,
                $user->latestConsent?->parental_consent_status,
                $preScore,
                $pre !== null && $pre->status === 'submitted' ? $pre->average_score : null,
                $pre !== null && $pre->status === 'submitted' ? $pre->submitted_at?->toDateTimeString() : null,
                $postScore,
                $post !== null && $post->status === 'submitted' ? $post->average_score : null,
                $post !== null && $post->status === 'submitted' ? $post->submitted_at?->toDateTimeString() : null,
                $preScore !== null && $postScore !== null ? (int) $postScore - (int) $preScore : null,
                $modules->get($user->id)?->where('status', 'completed')->count() ?? 0,
                $crossword->get($user->id)?->is_completed ? 1 : 0,
                $user->created_at?->toDateTimeString(),
            ];
        }

        return [
            'headers' => [
                'kode_peserta', 'kelas', 'consent_tercatat', 'consent_versi_teks', 'parental_status',
                'pretest_total', 'pretest_rata', 'pretest_waktu',
                'posttest_total', 'posttest_rata', 'posttest_waktu',
                'selisih_total', 'modul_selesai', 'tts_selesai', 'dibuat_pada',
            ],
            'rows' => $rows,
        ];
    }

    /**
     * Ekspor karakteristik responden (riwayat vaksinasi HPV, kategori skor < 72,9, selisih hari, skor TTS 20 soal).
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function responden(array $filters = []): array
    {
        $users = $this->participants($filters);

        $assessments = Assessment::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->get()
            ->groupBy(fn (Assessment $a) => $a->user_id.'|'.$a->type);

        $fullCrosswords = GameProgress::query()
            ->whereIn('user_id', $users->pluck('id'))
            ->where('game_type', CrosswordService::FULL_GAME_TYPE)
            ->where('module_number', 0)
            ->get()
            ->keyBy('user_id');

        $layout = $this->crosswordService->layout(0);
        $rows = [];

        foreach ($users as $user) {
            $pre = $assessments->get($user->id.'|pre')?->first();
            $post = $assessments->get($user->id.'|post')?->first();

            $preTotal = $pre !== null && $pre->status === 'submitted' ? (int) $pre->total_score : null;
            $postTotal = $post !== null && $post->status === 'submitted' ? (int) $post->total_score : null;

            $preCat = $preTotal === null
                ? null
                : ($preTotal >= AdminMetricsService::SELF_EFFICACY_THRESHOLD ? 'tinggi' : 'rendah');
            $postCat = $postTotal === null
                ? null
                : ($postTotal >= AdminMetricsService::SELF_EFFICACY_THRESHOLD ? 'tinggi' : 'rendah');

            $daysBetween = $pre?->submitted_at !== null && $post?->submitted_at !== null
                ? (int) $pre->submitted_at->startOfDay()->diffInDays($post->submitted_at->startOfDay())
                : null;

            $fullGame = $fullCrosswords->get($user->id);
            $entries = $fullGame !== null ? ($fullGame->saved_entries ?? []) : [];
            $cleanEntries = [];
            foreach ($entries as $k => $v) {
                $cleanEntries[$k] = strtoupper(trim($v));
            }
            $correctWords = $fullGame !== null ? $layout->countCorrectWords($cleanEntries) : 0;

            $rows[] = [
                self::anonymizedCode((int) $user->id),
                $user->schoolClass?->name,
                $user->hpv_vaccination_history,
                $preTotal,
                $preCat,
                $postTotal,
                $postCat,
                $daysBetween,
                $correctWords,
                $fullGame?->is_completed ? 1 : 0,
            ];
        }

        return [
            'headers' => [
                'kode_peserta', 'kelas', 'riwayat_vaksinasi_hpv',
                'pretest_total', 'pretest_kategori',
                'posttest_total', 'posttest_kategori',
                'selisih_hari_pre_post',
                'tts_lengkap_kata_benar', 'tts_lengkap_selesai',
            ],
            'rows' => $rows,
        ];
    }

    /**
     * Format panjang per butir asesmen untuk analisis statistik.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function butir(array $filters = []): array
    {
        $userIds = $this->participants($filters)->pluck('id');

        $assessments = Assessment::query()
            ->whereIn('user_id', $userIds)
            ->where('status', 'submitted')
            ->with('answers')
            ->get();

        $rows = [];

        foreach ($assessments as $assessment) {
            foreach ($assessment->answers->sortBy('item_number') as $answer) {
                $rows[] = [
                    self::anonymizedCode((int) $assessment->user_id),
                    $assessment->type,
                    $assessment->instrument_version,
                    (int) $answer->item_number,
                    (int) $answer->value,
                ];
            }
        }

        return [
            'headers' => ['kode_peserta', 'jenis_asesmen', 'versi_instrumen', 'nomor_butir', 'nilai'],
            'rows' => $rows,
        ];
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function kuis(array $filters = []): array
    {
        $userIds = $this->participants($filters)->pluck('id');

        $attempts = QuizAttempt::query()
            ->whereIn('user_id', $userIds)
            ->orderBy('user_id')
            ->orderBy('module_number')
            ->orderBy('attempted_at')
            ->orderBy('id')
            ->get();

        $rows = [];
        $sequence = [];

        foreach ($attempts as $attempt) {
            $key = $attempt->user_id.'|'.$attempt->module_number;
            $sequence[$key] = ($sequence[$key] ?? 0) + 1;

            $rows[] = [
                self::anonymizedCode((int) $attempt->user_id),
                (int) $attempt->module_number,
                $sequence[$key],
                (int) $attempt->score,
                (int) $attempt->total_questions,
                $attempt->attempted_at->toDateTimeString(),
            ];
        }

        return [
            'headers' => ['kode_peserta', 'modul', 'percobaan_ke', 'skor', 'total_soal', 'waktu'],
            'rows' => $rows,
        ];
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function tts(array $filters = []): array
    {
        $userIds = $this->participants($filters)->pluck('id');

        $games = GameProgress::query()
            ->whereIn('user_id', $userIds)
            ->where('game_type', 'crossword')
            ->orderBy('user_id')
            ->get();

        $rows = [];

        foreach ($games as $game) {
            $rows[] = [
                self::anonymizedCode((int) $game->user_id),
                $game->is_completed ? 1 : 0,
                (int) $game->hints_used,
                $game->revealed ? 1 : 0,
                $game->completed_at?->toDateTimeString(),
            ];
        }

        return [
            'headers' => ['kode_peserta', 'selesai', 'hint_terpakai', 'pernah_ungkap', 'waktu_selesai'],
            'rows' => $rows,
        ];
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null, class_ids?: list<int>|null}  $filters
     * @return array{headers: list<string>, rows: list<list<string|int|float|null>>}
     */
    public function rekapKelas(array $filters = []): array
    {
        $rows = [];

        // Cakupan guru tidak boleh melebar saat rekap per kelas dihitung.
        $scoped = [...$filters, 'class_ids' => $filters['class_ids'] ?? null];

        foreach ($this->metrics->perClass($scoped) as $row) {
            $rows[] = [
                $row['nama_kelas'],
                $row['jumlah_peserta'],
                $row['consent'],
                $row['pretest'],
                $row['modul_selesai'],
                $row['tts'],
                $row['posttest'],
                $row['pretest_rata'],
                $row['posttest_rata'],
                $row['selisih_rata'],
            ];
        }

        return [
            'headers' => [
                'kelas', 'jumlah_peserta', 'consent', 'pretest', 'modul_selesai',
                'tts', 'posttest', 'pretest_rata', 'posttest_rata', 'selisih_rata',
            ],
            'rows' => $rows,
        ];
    }

    /**
     * Merender CSV dengan BOM UTF-8 agar rapi di Excel.
     *
     * @param  array{headers: list<string>, rows: list<list<string|int|float|null>>}  $data
     */
    public function toCsv(array $data): string
    {
        $handle = fopen('php://temp', 'r+');

        if ($handle === false) {
            return '';
        }

        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $data['headers'], escape: '');

        foreach ($data['rows'] as $row) {
            fputcsv($handle, array_map(fn ($value) => $value ?? '', $row), escape: '');
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }

    public function filename(string $type): string
    {
        return sprintf('sehati-%s-%s.csv', $type, now()->format('Ymd-His'));
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null, class_ids?: list<int>|null}  $filters
     * @return Collection<int, User>
     */
    private function participants(array $filters): Collection
    {
        /** @var list<int>|null $scope */
        $scope = $filters['class_ids'] ?? null;

        return User::query()
            ->where('role', User::ROLE_PESERTA)
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($scope !== null, fn ($q) => $q->whereIn('class_id', $scope))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->where('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->where('created_at', '<=', $to.' 23:59:59'))
            ->with(['schoolClass:id,name', 'latestConsent'])
            ->orderBy('id')
            ->get();
    }

    public static function labelFor(string $type): string
    {
        return match ($type) {
            'peserta' => 'Peserta & Asesmen',
            'responden' => 'Karakteristik & Instrumen Resmi',
            'butir' => 'Jawaban per Butir',
            'kuis' => 'Kuis per Modul',
            'tts' => 'Teka-Teki Silang',
            'rekap-kelas' => 'Rekap Kelas',
            default => $type,
        };
    }

    public static function descriptionFor(string $type): string
    {
        return match ($type) {
            'peserta' => 'Satu baris per peserta: consent, skor pretest/posttest, selisih, modul selesai, status TTS.',
            'responden' => 'Riwayat vaksinasi HPV, kategori self-efficacy (< 72,9 rendah / ≥ 72,9 tinggi), selisih hari pre–post, dan skor TTS 20 kata.',
            'butir' => 'Format panjang untuk uji statistik: satu baris per butir asesmen per peserta.',
            'kuis' => 'Setiap percobaan kuis per modul beserta skornya.',
            'tts' => 'Status penyelesaian TTS, jumlah hint, dan pemakaian Tampilkan Jawaban.',
            'rekap-kelas' => 'Agregat per kelas tanpa identitas peserta.',
            default => '',
        };
    }
}
