<?php

namespace App\Models;

use Database\Factories\ConsentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $text_version
 * @property string $parental_consent_status
 * @property Carbon|null $consented_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Consent extends Model
{
    /** @use HasFactory<ConsentFactory> */
    use HasFactory;

    public const CURRENT_TEXT_VERSION = 'placeholder-v0.1';

    public const PARENTAL_BELUM_DITENTUKAN = 'belum_ditentukan';

    public const PARENTAL_TERCATAT = 'tercatat';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'text_version',
        'parental_consent_status',
        'consented_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'consented_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
