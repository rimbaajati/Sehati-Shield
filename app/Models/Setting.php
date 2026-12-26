<?php

namespace App\Models;

use App\Services\SettingsStore;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $key
 * @property string|null $value
 * @property string $type
 * @property int|null $updated_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['key', 'value', 'type', 'updated_by'])]
class Setting extends Model
{
    public const KEY_MODULES_SEQUENTIAL = 'modules_sequential';

    public const KEY_TTS_HINT_LIMIT = 'tts_hint_limit';

    public const KEY_TTS_PASSING_PERCENT = 'tts_passing_percent';

    public const KEY_TTS_MODULE_DURATION_SECONDS = 'tts_module_duration_seconds';

    public const KEY_TTS_FULL_DURATION_SECONDS = 'tts_full_duration_seconds';

    public const KEY_GAME_CROSSWORD_FULL_ENABLED = 'game_crossword_full_enabled';

    public const KEY_GAME_MYTH_FACT_ENABLED = 'game_myth_fact_enabled';

    public const KEY_GAME_MEMORY_MATCH_ENABLED = 'game_memory_match_enabled';

    public const KEY_GAME_HEALTHY_SHIELD_ENABLED = 'game_healthy_shield_enabled';

    public const KEY_POSTTEST_MIN_DAYS = 'posttest_min_days';

    public const KEY_POSTTEST_OPEN_AT = 'posttest_open_at';

    public const KEY_INSTRUMENT_VERSION = 'instrument_version';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * Nilai bawaan bila baris pengaturan belum pernah disimpan admin.
     *
     * @return array<string, array{value: string, type: string}>
     */
    public static function defaults(): array
    {
        return [
            self::KEY_MODULES_SEQUENTIAL => ['value' => '1', 'type' => 'bool'],
            self::KEY_TTS_HINT_LIMIT => ['value' => (string) config('sehati.tts_hint_limit', 3), 'type' => 'int'],
            self::KEY_TTS_PASSING_PERCENT => ['value' => '80', 'type' => 'int'],
            self::KEY_TTS_MODULE_DURATION_SECONDS => ['value' => (string) config('sehati.tts_module_duration_seconds', 180), 'type' => 'int'],
            self::KEY_TTS_FULL_DURATION_SECONDS => ['value' => '600', 'type' => 'int'],
            self::KEY_GAME_CROSSWORD_FULL_ENABLED => ['value' => '1', 'type' => 'bool'],
            self::KEY_GAME_MYTH_FACT_ENABLED => ['value' => '1', 'type' => 'bool'],
            self::KEY_GAME_MEMORY_MATCH_ENABLED => ['value' => '1', 'type' => 'bool'],
            self::KEY_GAME_HEALTHY_SHIELD_ENABLED => ['value' => '1', 'type' => 'bool'],
            self::KEY_POSTTEST_MIN_DAYS => ['value' => '0', 'type' => 'int'],
            self::KEY_POSTTEST_OPEN_AT => ['value' => '', 'type' => 'string'],
            self::KEY_INSTRUMENT_VERSION => ['value' => (string) config('sehati.instrument_version', 'lismidiati-2022-v1'), 'type' => 'string'],
        ];
    }

    public static function bool(string $key, bool $default): bool
    {
        $row = app(SettingsStore::class)->find($key);

        if ($row === null) {
            return $default;
        }

        return in_array($row->value, ['1', 'true', 'ya'], true);
    }

    public static function int(string $key, int $default): int
    {
        $row = app(SettingsStore::class)->find($key);

        if ($row === null || $row->value === null || $row->value === '') {
            return $default;
        }

        return (int) $row->value;
    }

    public static function str(string $key, string $default = ''): string
    {
        $row = app(SettingsStore::class)->find($key);

        if ($row === null || $row->value === null) {
            return $default;
        }

        return (string) $row->value;
    }

    public static function put(string $key, string $value, string $type, ?int $updatedBy = null): void
    {
        self::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type, 'updated_by' => $updatedBy],
        );

        app(SettingsStore::class)->forget();
    }
}
