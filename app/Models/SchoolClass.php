<?php

namespace App\Models;

use Database\Factories\SchoolClassFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SchoolClass extends Model
{
    /** @use HasFactory<SchoolClassFactory> */
    use HasFactory;

    protected $table = 'classes';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'class_code',
        'teacher_id',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * @return HasMany<User, $this>
     */
    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'class_id');
    }

    public static function normalizeCodeInput(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $compact = preg_replace('/\s+/', '', trim($raw)) ?? '';

        return $compact !== '' ? Str::upper($compact) : null;
    }

    /**
     * Mencari kelas dari input kode kelas peserta, mendukung alias umum kelas 7-9
     * bila belum ada kelas lain yang memakai kode persisnya.
     */
    public static function findByCodeInput(?string $raw): ?self
    {
        $code = self::normalizeCodeInput($raw);
        if ($code === null) {
            return null;
        }

        $exact = self::query()->where('class_code', $code)->first();
        if ($exact !== null) {
            return $exact;
        }

        $aliases = [
            '7' => 'KELAS7',
            'VII' => 'KELAS7',
            'KLS7' => 'KELAS7',
            'KELASVII' => 'KELAS7',
            '8' => 'KELAS8',
            'VIII' => 'KELAS8',
            'KLS8' => 'KELAS8',
            'KELASVIII' => 'KELAS8',
            '9' => 'KELAS9',
            'IX' => 'KELAS9',
            'KLS9' => 'KELAS9',
            'KELASIX' => 'KELAS9',
        ];

        if (! isset($aliases[$code])) {
            return null;
        }

        return self::query()->where('class_code', $aliases[$code])->first();
    }
}
