<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

/**
 * Kelas murni pembentuk dan validator grid Teka-Teki Silang (tanpa akses database).
 *
 * @phpstan-type NormalizedWord array{
 *     id: int,
 *     number: int,
 *     direction: 'mendatar'|'menurun',
 *     answer: string,
 *     length: int,
 *     row: int,
 *     col: int,
 *     clue: string,
 * }
 * @phpstan-type PublicWord array{
 *     id: int,
 *     number: int,
 *     direction: 'mendatar'|'menurun',
 *     length: int,
 *     row: int,
 *     col: int,
 *     clue: string,
 * }
 * @phpstan-type ActiveCell array{
 *     key: string,
 *     row: int,
 *     col: int,
 *     number: int|null,
 * }
 */
final class CrosswordLayout
{
    public const int MAX_ROWS = 18;

    public const int MAX_COLS = 15;

    private int $rowCount = 0;

    private int $colCount = 0;

    /**
     * Peta "row,col" => huruf kapital A-Z (khusus penggunaan di server).
     *
     * @var array<string, string>
     */
    private array $answersByCell = [];

    /**
     * Daftar sel aktif terurut baris lalu kolom (tanpa huruf jawaban).
     *
     * @var list<ActiveCell>
     */
    private array $activeCells = [];

    /**
     * Peta cepat "row,col" => sel aktif.
     *
     * @var array<string, ActiveCell>
     */
    private array $activeCellMap = [];

    /**
     * Daftar kata dengan nomor terhitung standar.
     *
     * @var list<NormalizedWord>
     */
    private array $words = [];

    /**
     * @param  iterable<int, array<string, mixed>|object>  $rawWords
     */
    public function __construct(iterable $rawWords)
    {
        $entries = $this->normalizeEntries($rawWords);

        if ($entries === []) {
            throw new InvalidArgumentException('Daftar kata TTS tidak boleh kosong.');
        }

        $this->buildAndValidate($entries);
    }

    /**
     * @param  iterable<int, array<string, mixed>|object>  $words
     */
    public static function fromWords(iterable $words): self
    {
        return new self($words);
    }

    public static function cellKey(int $row, int $col): string
    {
        return "{$row},{$col}";
    }

    public function rowCount(): int
    {
        return $this->rowCount;
    }

    public function colCount(): int
    {
        return $this->colCount;
    }

    public function totalCells(): int
    {
        return count($this->activeCells);
    }

    public function wordCount(): int
    {
        return count($this->words);
    }

    /**
     * Menghitung jumlah kata yang seluruh kotak hurufnya sudah diisi dengan benar (1 poin per kata).
     *
     * @param  array<string, string>  $entries
     */
    public function countCorrectWords(array $entries): int
    {
        $correctWords = 0;

        foreach ($this->words as $word) {
            $allMatch = true;

            for ($offset = 0; $offset < $word['length']; $offset++) {
                $r = $word['direction'] === 'mendatar' ? $word['row'] : $word['row'] + $offset;
                $c = $word['direction'] === 'mendatar' ? $word['col'] + $offset : $word['col'];
                $key = self::cellKey($r, $c);

                if (($entries[$key] ?? null) !== $word['answer'][$offset]) {
                    $allMatch = false;
                    break;
                }
            }

            if ($allMatch) {
                $correctWords++;
            }
        }

        return $correctWords;
    }

    /**
     * Daftar sel aktif untuk dikirim ke browser (tanpa huruf jawaban).
     *
     * @return list<ActiveCell>
     */
    public function activeCells(): array
    {
        return $this->activeCells;
    }

    public function isActiveCell(int $row, int $col): bool
    {
        return $this->hasCellKey(self::cellKey($row, $col));
    }

    public function hasCellKey(string $cellKey): bool
    {
        return array_key_exists($cellKey, $this->activeCellMap);
    }

    /**
     * Peta jawaban benar per sel ("baris,kolom" => huruf). Khusus pemakaian di server.
     *
     * @return array<string, string>
     */
    public function answerMap(): array
    {
        return $this->answersByCell;
    }

    public function answerAt(string $cellKey): ?string
    {
        return $this->answersByCell[$cellKey] ?? null;
    }

    /**
     * Menghasilkan huruf klu awal deterministik (1-2 huruf per kata, diambil dari kunci jawaban)
     * sebagai placeholder visual tanpa membocorkan seluruh kata jawaban.
     *
     * @return array<string, string>
     */
    public function starterClues(): array
    {
        /** @var array<string, string> $clues */
        $clues = [];
        /** @var array<int, list<string>> $cellsByWordIndex */
        $cellsByWordIndex = [];
        /** @var array<string, list<int>> $wordsByCell */
        $wordsByCell = [];
        /** @var array<int, int> $maxByWordIndex */
        $maxByWordIndex = [];

        foreach ($this->words as $idx => $word) {
            $keys = [];
            for ($offset = 0; $offset < $word['length']; $offset++) {
                $r = $word['direction'] === 'mendatar' ? $word['row'] : $word['row'] + $offset;
                $c = $word['direction'] === 'mendatar' ? $word['col'] + $offset : $word['col'];
                $key = self::cellKey($r, $c);
                $keys[] = $key;
                $wordsByCell[$key][] = $idx;
            }
            $cellsByWordIndex[$idx] = $keys;
            $maxByWordIndex[$idx] = $word['length'] >= 6 ? 2 : 1;
        }

        foreach ($this->words as $idx => $word) {
            $target = $maxByWordIndex[$idx];
            $len = $word['length'];
            $keys = $cellsByWordIndex[$idx];

            $candidateOffsets = array_values(array_unique([
                0,
                intdiv($len, 2),
                1,
                max(0, $len - 2),
                ...range(0, $len - 1),
            ]));

            foreach ([false, true] as $allowIntersection) {
                foreach ($candidateOffsets as $offset) {
                    if ($this->countCluesInCells($keys, $clues) >= $target) {
                        break 2;
                    }

                    $key = $keys[$offset];
                    if (array_key_exists($key, $clues)) {
                        continue;
                    }

                    $memberIndices = $wordsByCell[$key] ?? [];
                    $isIntersection = count($memberIndices) > 1;
                    if ($isIntersection !== $allowIntersection) {
                        continue;
                    }

                    $allowed = true;
                    foreach ($memberIndices as $memberIdx) {
                        if ($this->countCluesInCells($cellsByWordIndex[$memberIdx], $clues) >= $maxByWordIndex[$memberIdx]) {
                            $allowed = false;
                            break;
                        }
                    }

                    if (! $allowed) {
                        continue;
                    }

                    $clues[$key] = $this->answersByCell[$key];
                }
            }
        }

        ksort($clues);

        return $clues;
    }

    /**
     * @param  list<string>  $cellKeys
     * @param  array<string, string>  $clues
     */
    private function countCluesInCells(array $cellKeys, array $clues): int
    {
        $count = 0;
        foreach ($cellKeys as $key) {
            if (array_key_exists($key, $clues)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Daftar kata beserta nomor petunjuk untuk dikirim ke browser (tanpa huruf jawaban).
     *
     * @return list<PublicWord>
     */
    public function words(): array
    {
        return array_map(
            static fn (array $word): array => [
                'id' => $word['id'],
                'number' => $word['number'],
                'direction' => $word['direction'],
                'length' => $word['length'],
                'row' => $word['row'],
                'col' => $word['col'],
                'clue' => $word['clue'],
            ],
            $this->words,
        );
    }

    /**
     * Daftar kata lengkap beserta jawabannya (khusus kebutuhan seeder/server/tes).
     *
     * @return list<NormalizedWord>
     */
    public function wordsWithAnswers(): array
    {
        return $this->words;
    }

    /**
     * Struktur grid publik yang aman dikirim via Inertia ke browser.
     *
     * @return array{
     *     rows: int,
     *     cols: int,
     *     cells: list<ActiveCell>,
     * }
     */
    public function publicGrid(): array
    {
        return [
            'rows' => $this->rowCount,
            'cols' => $this->colCount,
            'cells' => $this->activeCells,
        ];
    }

    /**
     * Representasi teks ASCII dari papan final.
     */
    public function toAscii(): string
    {
        $lines = [];

        for ($r = 0; $r < $this->rowCount; $r++) {
            $rowChars = [];
            for ($c = 0; $c < $this->colCount; $c++) {
                $key = self::cellKey($r, $c);
                $rowChars[] = $this->answersByCell[$key] ?? '.';
            }
            $lines[] = implode(' ', $rowChars);
        }

        return implode("\n", $lines);
    }

    /**
     * @param  iterable<int, array<string, mixed>|object>  $rawWords
     * @return list<array{
     *     id: int,
     *     direction: 'mendatar'|'menurun',
     *     answer: string,
     *     length: int,
     *     row: int,
     *     col: int,
     *     clue: string,
     * }>
     */
    private function normalizeEntries(iterable $rawWords): array
    {
        $entries = [];
        $fallbackId = 1;

        foreach ($rawWords as $item) {
            $data = is_array($item) ? $item : [
                'id' => $item->id ?? null,
                'direction' => $item->direction ?? null,
                'answer' => $item->answer ?? null,
                'row' => $item->row ?? null,
                'col' => $item->col ?? null,
                'clue' => $item->clue ?? null,
            ];

            $id = isset($data['id']) && is_numeric($data['id']) ? (int) $data['id'] : $fallbackId;
            $fallbackId++;

            $direction = $data['direction'] ?? null;
            if ($direction !== 'mendatar' && $direction !== 'menurun') {
                throw new InvalidArgumentException('Arah kata TTS harus "mendatar" atau "menurun".');
            }

            $answer = $data['answer'] ?? null;
            if (! is_string($answer) || preg_match('/^[A-Z]+$/', $answer) !== 1) {
                throw new InvalidArgumentException(
                    sprintf('Jawaban kata "%s" harus hanya terdiri dari huruf kapital A-Z.', (string) $answer),
                );
            }

            $length = strlen($answer);
            if ($length < 2) {
                throw new InvalidArgumentException("Jawaban kata \"{$answer}\" minimal harus terdiri dari 2 huruf.");
            }

            $clue = $data['clue'] ?? null;
            if (! is_string($clue) || trim($clue) === '') {
                throw new InvalidArgumentException("Petunjuk untuk kata \"{$answer}\" tidak boleh kosong.");
            }

            if (mb_stripos($clue, $answer, 0, 'UTF-8') !== false) {
                throw new InvalidArgumentException("Petunjuk untuk kata \"{$answer}\" tidak boleh mengandung jawabannya sendiri.");
            }

            $row = $data['row'] ?? null;
            $col = $data['col'] ?? null;

            if (! is_int($row) || ! is_int($col)) {
                throw new InvalidArgumentException("Posisi baris dan kolom untuk kata \"{$answer}\" harus berupa bilangan bulat.");
            }

            if ($row < 0 || $col < 0) {
                throw new InvalidArgumentException("Posisi kata \"{$answer}\" tidak boleh bernilai negatif.");
            }

            $endRow = $direction === 'mendatar' ? $row : $row + $length - 1;
            $endCol = $direction === 'mendatar' ? $col + $length - 1 : $col;

            if ($endRow >= self::MAX_ROWS || $endCol >= self::MAX_COLS) {
                throw new InvalidArgumentException(
                    sprintf(
                        'Kata "%s" melebihi ukuran maksimum grid (%d baris x %d kolom).',
                        $answer,
                        self::MAX_ROWS,
                        self::MAX_COLS,
                    ),
                );
            }

            $entries[] = [
                'id' => $id,
                'direction' => $direction,
                'answer' => $answer,
                'length' => $length,
                'row' => $row,
                'col' => $col,
                'clue' => trim($clue),
            ];
        }

        return $entries;
    }

    /**
     * @param  list<array{
     *     id: int,
     *     direction: 'mendatar'|'menurun',
     *     answer: string,
     *     length: int,
     *     row: int,
     *     col: int,
     *     clue: string,
     * }>  $entries
     */
    private function buildAndValidate(array $entries): void
    {
        /** @var array<string, string> $answersByCell */
        $answersByCell = [];
        /** @var array<string, array{mendatar?: int, menurun?: int}> $wordIndexByCell */
        $wordIndexByCell = [];
        /** @var array<string, array<string, true>> $registeredRuns */
        $registeredRuns = [
            'mendatar' => [],
            'menurun' => [],
        ];

        $maxRow = 0;
        $maxCol = 0;

        foreach ($entries as $wordIdx => $entry) {
            $cellKeys = [];
            $len = $entry['length'];

            for ($offset = 0; $offset < $len; $offset++) {
                $r = $entry['direction'] === 'mendatar' ? $entry['row'] : $entry['row'] + $offset;
                $c = $entry['direction'] === 'mendatar' ? $entry['col'] + $offset : $entry['col'];
                $key = self::cellKey($r, $c);
                $letter = $entry['answer'][$offset];

                if (isset($wordIndexByCell[$key][$entry['direction']])) {
                    throw new InvalidArgumentException(
                        "Dua kata berarah {$entry['direction']} tumpang tindih pada sel ({$r}, {$c}).",
                    );
                }

                if (isset($answersByCell[$key]) && $answersByCell[$key] !== $letter) {
                    throw new InvalidArgumentException(
                        "Huruf persimpangan tidak cocok pada sel ({$r}, {$c}): '{$answersByCell[$key]}' vs '{$letter}'.",
                    );
                }

                $answersByCell[$key] = $letter;
                $wordIndexByCell[$key][$entry['direction']] = $wordIdx;
                $cellKeys[] = $key;
                $maxRow = max($maxRow, $r);
                $maxCol = max($maxCol, $c);
            }

            $registeredRuns[$entry['direction']][implode('|', $cellKeys)] = true;
        }

        $rowCount = $maxRow + 1;
        $colCount = $maxCol + 1;

        if ($rowCount > self::MAX_ROWS || $colCount > self::MAX_COLS) {
            throw new InvalidArgumentException(
                sprintf('Ukuran grid %dx%d melebihi batas maksimum %dx%d.', $rowCount, $colCount, self::MAX_ROWS, self::MAX_COLS),
            );
        }

        // Validasi bahwa tidak ada dua kata searah bersentuhan ujung-ke-ujung maupun sel bersebelahan
        // yang membentuk deretan >= 2 huruf tak terdaftar di kedua arah.
        for ($r = 0; $r < $rowCount; $r++) {
            $run = [];
            for ($c = 0; $c <= $colCount; $c++) {
                $key = self::cellKey($r, $c);
                if ($c < $colCount && isset($answersByCell[$key])) {
                    $run[] = $key;
                } else {
                    if (count($run) >= 2 && ! isset($registeredRuns['mendatar'][implode('|', $run)])) {
                        throw new InvalidArgumentException(
                            sprintf('Terdapat deretan huruf mendatar tak terdaftar pada baris %d (%s).', $r, implode(' -> ', $run)),
                        );
                    }
                    $run = [];
                }
            }
        }

        for ($c = 0; $c < $colCount; $c++) {
            $run = [];
            for ($r = 0; $r <= $rowCount; $r++) {
                $key = self::cellKey($r, $c);
                if ($r < $rowCount && isset($answersByCell[$key])) {
                    $run[] = $key;
                } else {
                    if (count($run) >= 2 && ! isset($registeredRuns['menurun'][implode('|', $run)])) {
                        throw new InvalidArgumentException(
                            sprintf('Terdapat deretan huruf menurun tak terdaftar pada kolom %d (%s).', $c, implode(' -> ', $run)),
                        );
                    }
                    $run = [];
                }
            }
        }

        // Validasi persimpangan tiap kata & keterhubungan seluruh graf kata.
        /** @var array<int, list<int>> $adjacency */
        $adjacency = array_fill(0, count($entries), []);
        foreach ($wordIndexByCell as $dirs) {
            if (isset($dirs['mendatar'], $dirs['menurun'])) {
                $acrossIdx = $dirs['mendatar'];
                $downIdx = $dirs['menurun'];
                $adjacency[$acrossIdx][] = $downIdx;
                $adjacency[$downIdx][] = $acrossIdx;
            }
        }

        foreach ($entries as $wordIdx => $entry) {
            if ($adjacency[$wordIdx] === []) {
                throw new InvalidArgumentException(
                    "Kata \"{$entry['answer']}\" harus berpotongan dengan minimal satu kata lain.",
                );
            }
        }

        $visited = [0 => true];
        $queue = [0];
        while ($queue !== []) {
            $current = array_shift($queue);
            foreach ($adjacency[$current] as $neighbor) {
                if (! isset($visited[$neighbor])) {
                    $visited[$neighbor] = true;
                    $queue[] = $neighbor;
                }
            }
        }

        if (count($visited) !== count($entries)) {
            throw new InvalidArgumentException('Seluruh kata TTS harus terhubung menjadi satu kesatuan.');
        }

        // Penomoran standar: baca baris demi baris, kiri ke kanan; sel awal yang sama berbagi satu nomor.
        /** @var array<string, array{row: int, col: int}> $startPositions */
        $startPositions = [];
        foreach ($entries as $entry) {
            $startKey = self::cellKey($entry['row'], $entry['col']);
            $startPositions[$startKey] = [
                'row' => $entry['row'],
                'col' => $entry['col'],
            ];
        }

        uasort(
            $startPositions,
            static fn (array $a, array $b): int => $a['row'] !== $b['row']
                ? $a['row'] <=> $b['row']
                : $a['col'] <=> $b['col'],
        );

        /** @var array<string, int> $numberByStartCell */
        $numberByStartCell = [];
        $nextNumber = 1;
        foreach (array_keys($startPositions) as $startKey) {
            $numberByStartCell[$startKey] = $nextNumber;
            $nextNumber++;
        }

        $normalizedWords = [];
        foreach ($entries as $entry) {
            $startKey = self::cellKey($entry['row'], $entry['col']);
            $normalizedWords[] = [
                'id' => $entry['id'],
                'number' => $numberByStartCell[$startKey],
                'direction' => $entry['direction'],
                'answer' => $entry['answer'],
                'length' => $entry['length'],
                'row' => $entry['row'],
                'col' => $entry['col'],
                'clue' => $entry['clue'],
            ];
        }

        usort($normalizedWords, static function (array $a, array $b): int {
            if ($a['number'] !== $b['number']) {
                return $a['number'] <=> $b['number'];
            }

            return $a['direction'] === $b['direction']
                ? 0
                : ($a['direction'] === 'mendatar' ? -1 : 1);
        });

        $activeCells = [];
        $activeCellMap = [];
        for ($r = 0; $r < $rowCount; $r++) {
            for ($c = 0; $c < $colCount; $c++) {
                $key = self::cellKey($r, $c);
                if (! isset($answersByCell[$key])) {
                    continue;
                }

                $cell = [
                    'key' => $key,
                    'row' => $r,
                    'col' => $c,
                    'number' => $numberByStartCell[$key] ?? null,
                ];
                $activeCells[] = $cell;
                $activeCellMap[$key] = $cell;
            }
        }

        ksort($answersByCell);

        $this->rowCount = $rowCount;
        $this->colCount = $colCount;
        $this->answersByCell = $answersByCell;
        $this->activeCells = $activeCells;
        $this->activeCellMap = $activeCellMap;
        $this->words = $normalizedWords;
    }
}
