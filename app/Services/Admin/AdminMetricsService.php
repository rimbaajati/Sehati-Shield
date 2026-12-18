<?php

namespace App\Services\Admin;

use App\Models\Assessment;
use App\Models\GameProgress;
use App\Models\ModuleProgress;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\JourneyService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh angka panel admin dihitung di sini agar halaman dan ekspor tidak pernah berbeda.
 * Tidak ada kolom yang didenormalisasi; semua agregat memakai GROUP BY (PRD bagian 11).
 */
class AdminMetricsService
{
    public const SELF_EFFICACY_THRESHOLD = 72.9;

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array<string, int>
     */
    public function overview(array $filters = []): array
    {
        $participants = $this->participantQuery($filters);

        $total = (clone $participants)->count();
        $consented = (clone $participants)
            ->whereHas('consents', fn ($q) => $q->whereNotNull('consented_at'))
            ->count();

        $pretestSubmitted = $this->submittedCount('pre', $filters);
        $posttestSubmitted = $this->submittedCount('post', $filters);
        $moduleCompleted = $this->moduleCompletionTotal($filters);
        $crosswordCompleted = $this->crosswordCompletedCount($filters);
        $fullyCompleted = (clone $participants)
            ->whereHas('assessments', fn ($q) => $q->where('type', 'post')->where('status', 'submitted'))
            ->whereHas('gameProgress', fn ($q) => $q->where('game_type', 'crossword')->where('is_completed', true))
            ->whereHas('moduleProgress', fn ($q) => $q->where('status', 'completed'), '>=', JourneyService::TOTAL_MODULES)
            ->count();

        return [
            'totalPeserta' => $total,
            'pesertaConsent' => $consented,
            'pesertaBelumConsent' => $total - $consented,
            'pretestTerkirim' => $pretestSubmitted,
            'posttestTerkirim' => $posttestSubmitted,
            'crosswordSelesai' => $crosswordCompleted,
            'modulSelesaiTotal' => $moduleCompleted,
            'pesertaSelesaiPenuh' => $fullyCompleted,
        ];
    }

    /**
     * Funnel empat langkah: berapa peserta yang mencapai tiap langkah.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return list<array{key: string, label: string, jumlah: int, persen: float}>
     */
    public function funnel(array $filters = []): array
    {
        $overview = $this->overview($filters);

        $consented = $overview['pesertaConsent'];
        $pretest = $overview['pretestTerkirim'];
        $modul = $this->participantIdsWithAllModules($filters);
        $tts = $overview['crosswordSelesai'];
        $posttest = $overview['posttestTerkirim'];

        $base = max(1, $consented);

        return [
            ['key' => 'consent', 'label' => 'Menyetujui data', 'jumlah' => $consented, 'persen' => 100.0],
            ['key' => 'pretest', 'label' => 'Pretest terkirim', 'jumlah' => $pretest, 'persen' => $this->percent($pretest, $base)],
            ['key' => 'modul', 'label' => JourneyService::TOTAL_MODULES.' modul selesai', 'jumlah' => $modul, 'persen' => $this->percent($modul, $base)],
            ['key' => 'tts', 'label' => 'TTS selesai', 'jumlah' => $tts, 'persen' => $this->percent($tts, $base)],
            ['key' => 'posttest', 'label' => 'Posttest terkirim', 'jumlah' => $posttest, 'persen' => $this->percent($posttest, $base)],
        ];
    }

    /**
     * Rata-rata skor pretest dan posttest (hanya asesmen berstatus submitted).
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{pretestRata: float|null, posttestRata: float|null, selisihRata: float|null, jumlahPasangan: int}
     */
    public function selfEfficacy(array $filters = []): array
    {
        $pretest = $this->averageScore('pre', $filters);
        $posttest = $this->averageScore('post', $filters);

        $pairs = $this->pairedScores($filters);
        $selisih = $pairs === [] ? null : round(array_sum($pairs) / count($pairs), 2);

        return [
            'pretestRata' => $pretest,
            'posttestRata' => $posttest,
            'selisihRata' => $selisih,
            'jumlahPasangan' => count($pairs),
        ];
    }

    /**
     * Rekap per kelas untuk tabel dan ekspor.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null, class_ids?: list<int>|null}  $filters
     * @return list<array<string, mixed>>
     */
    public function perClass(array $filters = []): array
    {
        $classes = SchoolClass::query()
            ->with('teacher:id,username,name')
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->whereKey($id))
            ->when($filters['class_ids'] ?? null, fn ($q, $ids) => $q->whereIn('id', $ids))
            ->orderBy('name')
            ->get();

        $rows = [];

        foreach ($classes as $class) {
            $classFilter = [...$filters, 'class_id' => $class->id, 'class_ids' => null];
            $overview = $this->overview($classFilter);
            $scores = $this->selfEfficacy($classFilter);

            $rows[] = [
                'class_id' => $class->id,
                'nama_kelas' => $class->name,
                'guru' => $class->teacher?->username,
                'jumlah_peserta' => $overview['totalPeserta'],
                'consent' => $overview['pesertaConsent'],
                'pretest' => $overview['pretestTerkirim'],
                'modul_selesai' => $overview['modulSelesaiTotal'],
                'tts' => $overview['crosswordSelesai'],
                'posttest' => $overview['posttestTerkirim'],
                'pretest_rata' => $scores['pretestRata'],
                'posttest_rata' => $scores['posttestRata'],
                'selisih_rata' => $scores['selisihRata'],
            ];
        }

        return $rows;
    }

    /**
     * Rekap per modul: rata-rata percobaan pertama dan terbaik.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return list<array<string, mixed>>
     */
    public function perModule(array $filters = []): array
    {
        $rows = [];

        for ($number = 1; $number <= JourneyService::TOTAL_MODULES; $number++) {
            $completed = $this->moduleProgressQuery($filters)
                ->where('module_number', $number)
                ->where('status', 'completed')
                ->count();

            $avgFirst = $this->averageQuizScore($number, $filters, firstOnly: true);
            $avgBest = $this->averageQuizScore($number, $filters, firstOnly: false);

            $rows[] = [
                'modul' => $number,
                'selesai' => $completed,
                'rata_percobaan_pertama' => $avgFirst,
                'rata_terbaik' => $avgBest,
            ];
        }

        return $rows;
    }

    /**
     * Distribusi kategori self-efficacy memakai ambang penelitian (KEPUTUSAN bagian 16).
     * Hanya untuk admin/peneliti; tidak pernah dikirim ke peserta.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{pretest: array{rendah: int, tinggi: int}, posttest: array{rendah: int, tinggi: int}}
     */
    public function efficacyDistribution(array $filters = []): array
    {
        return [
            'pretest' => $this->distributionFor('pre', $filters),
            'posttest' => $this->distributionFor('post', $filters),
        ];
    }

    /**
     * Statistik TTS: penyelesaian, hint terpakai, dan pemakaian Tampilkan Jawaban.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{selesai: int, rata_hint: float, pernah_ungkap: int}
     */
    public function crosswordStats(array $filters = []): array
    {
        $query = GameProgress::query()
            ->where('game_type', 'crossword')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'));

        $selesai = (clone $query)->where('is_completed', true)->count();
        $rataHint = (float) round((float) (clone $query)->avg('hints_used'), 2);
        $pernahUngkap = (clone $query)->where('revealed', true)->count();

        return [
            'selesai' => $selesai,
            'rata_hint' => $rataHint,
            'pernah_ungkap' => $pernahUngkap,
        ];
    }

    /**
     * Tren jumlah pendaftaran per hari selama 14 hari terakhir.
     *
     * @return list<array{tanggal: string, jumlah: int}>
     */
    public function registrationTrend(int $days = 14): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = User::query()
            ->where('role', User::ROLE_PESERTA)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        $result = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i)->toDateString();
            $result[] = ['tanggal' => $date, 'jumlah' => (int) ($rows[$date] ?? 0)];
        }

        return $result;
    }

    /**
     * Keadaan yang perlu perhatian admin.
     *
     * @return array{pending_reviews: int, konten_placeholder: int, kelas_tanpa_guru: int}
     */
    public function attention(): array
    {
        /** @var array<string, list<string>> $columns */
        $columns = [
            'modules' => ['title', 'description'],
            'module_cards' => ['title', 'body'],
            'quiz_questions' => ['question', 'explanation'],
            'assessment_items' => ['statement'],
            'crossword_words' => ['clue'],
            'crossword_facts' => ['teks'],
        ];

        $placeholder = 0;

        foreach ($columns as $table => $fields) {
            $placeholder += DB::table($table)
                ->where(function ($query) use ($fields) {
                    foreach ($fields as $field) {
                        $query->orWhere($field, 'like', '%PLACEHOLDER%');
                    }
                })
                ->count();
        }

        return [
            'pending_reviews' => $placeholder,
            'konten_placeholder' => $placeholder,
            'kelas_tanpa_guru' => SchoolClass::query()->whereDoesntHave('teacher')->count(),
        ];
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null, class_ids?: list<int>|null}  $filters
     * @return Builder<User>
     */
    private function participantQuery(array $filters): Builder
    {
        /** @var list<int>|null $scope */
        $scope = $filters['class_ids'] ?? null;

        return User::query()
            ->where('role', User::ROLE_PESERTA)
            ->when($filters['class_id'] ?? null, fn ($q, $id) => $q->where('class_id', $id))
            ->when($scope !== null, fn ($q) => $q->whereIn('class_id', $scope))
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->where('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->where('created_at', '<=', $to.' 23:59:59'));
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function submittedCount(string $type, array $filters): int
    {
        return Assessment::query()
            ->where('type', $type)
            ->where('status', 'submitted')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->count();
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function moduleCompletionTotal(array $filters): int
    {
        return $this->moduleProgressQuery($filters)->where('status', 'completed')->count();
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function crosswordCompletedCount(array $filters): int
    {
        return GameProgress::query()
            ->where('game_type', 'crossword')
            ->where('is_completed', true)
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->count();
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function participantIdsWithAllModules(array $filters): int
    {
        return DB::query()
            ->fromSub(
                $this->moduleProgressQuery($filters)
                    ->where('status', 'completed')
                    ->selectRaw('user_id, COUNT(DISTINCT module_number) as jumlah_modul')
                    ->groupBy('user_id'),
                'selesai',
            )
            ->where('jumlah_modul', '>=', JourneyService::TOTAL_MODULES)
            ->count();
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return Builder<ModuleProgress>
     */
    private function moduleProgressQuery(array $filters): Builder
    {
        return ModuleProgress::query()
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'));
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function averageScore(string $type, array $filters): ?float
    {
        $avg = Assessment::query()
            ->where('type', $type)
            ->where('status', 'submitted')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->avg('average_score');

        return $avg === null ? null : round((float) $avg, 2);
    }

    /**
     * Selisih posttest - pretest hanya untuk peserta yang mengirim keduanya.
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return list<float>
     */
    private function pairedScores(array $filters): array
    {
        $pre = Assessment::query()
            ->where('type', 'pre')->where('status', 'submitted')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->pluck('total_score', 'user_id');

        $post = Assessment::query()
            ->where('type', 'post')->where('status', 'submitted')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->pluck('total_score', 'user_id');

        $diffs = [];

        foreach ($post as $userId => $postScore) {
            if ($pre->has($userId)) {
                $diffs[] = (float) ((int) $postScore - (int) $pre[$userId]);
            }
        }

        return $diffs;
    }

    /**
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     * @return array{rendah: int, tinggi: int}
     */
    private function distributionFor(string $type, array $filters): array
    {
        // Ambang 72,9 berlaku pada SKOR TOTAL instrumen (23-115), bukan rata-rata butir.
        $scores = Assessment::query()
            ->where('type', $type)
            ->where('status', 'submitted')
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->pluck('total_score');

        $rendah = $scores->filter(fn ($s) => (float) $s < self::SELF_EFFICACY_THRESHOLD)->count();

        return ['rendah' => $rendah, 'tinggi' => $scores->count() - $rendah];
    }

    /**
     * Rata-rata skor kuis; percobaan pertama diambil dari attempted_at paling awal, bukan MIN(score).
     *
     * @param  array{from?: string|null, to?: string|null, class_id?: int|null}  $filters
     */
    private function averageQuizScore(int $moduleNumber, array $filters, bool $firstOnly): ?float
    {
        $attempts = DB::table('quiz_attempts')
            ->where('module_number', $moduleNumber)
            ->whereIn('user_id', $this->participantQuery($filters)->select('id'))
            ->when($firstOnly, function ($query) {
                $query->whereIn('id', function ($sub) {
                    $sub->selectRaw('MIN(id)')
                        ->from('quiz_attempts as qa')
                        ->whereColumn('qa.user_id', 'quiz_attempts.user_id')
                        ->whereColumn('qa.module_number', 'quiz_attempts.module_number')
                        ->groupBy('qa.user_id', 'qa.module_number');
                });
            })
            ->pluck('score');

        return $attempts->isEmpty() ? null : round((float) $attempts->avg(), 2);
    }

    private function percent(int $value, int $base): float
    {
        return round($value / max(1, $base) * 100, 1);
    }
}
