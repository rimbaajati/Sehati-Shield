<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $game_type
 * @property int $sort_order
 * @property string $prompt
 * @property bool|null $answer_bool
 * @property string $secondary_text
 * @property string|null $category
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class MiniGameItem extends Model
{
    public const TYPE_MYTH_FACT = 'myth_fact';

    public const TYPE_MEMORY_MATCH = 'memory_match';

    public const TYPE_HEALTHY_SHIELD = 'healthy_shield';

    /**
     * @var list<string>
     */
    public const TYPES = [
        self::TYPE_MYTH_FACT,
        self::TYPE_MEMORY_MATCH,
        self::TYPE_HEALTHY_SHIELD,
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'game_type',
        'sort_order',
        'prompt',
        'answer_bool',
        'secondary_text',
        'category',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'answer_bool' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Data bawaan mini-game agar seeder dan fallback memakai satu sumber kebenaran.
     *
     * @return list<array{
     *     game_type: string,
     *     sort_order: int,
     *     prompt: string,
     *     answer_bool: bool|null,
     *     secondary_text: string,
     *     category: string|null,
     *     is_active: bool,
     * }>
     */
    public static function defaultSeedRows(): array
    {
        return [
            // Mitos vs Fakta (8 kartu)
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 1,
                'prompt' => 'Kanker serviks hanya bisa dicegah setelah dewasa dan menikah.',
                'answer_bool' => false,
                'secondary_text' => 'Mitos! Pencegahan melalui edukasi, pola hidup sehat, dan vaksinasi HPV justru sangat efektif dimulai sejak usia remaja.',
                'category' => 'Vaksinasi HPV',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 2,
                'prompt' => 'Sebagian besar kasus kanker serviks berkaitan dengan infeksi virus HPV (Human Papillomavirus).',
                'answer_bool' => true,
                'secondary_text' => 'Fakta! Infeksi HPV tipe risiko tinggi yang menetap dalam jangka panjang merupakan penyebab utama kanker serviks.',
                'category' => 'Mengenal HPV',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 3,
                'prompt' => 'Infeksi HPV selalu langsung menimbulkan gejala nyeri atau keluhan yang mudah dirasakan.',
                'answer_bool' => false,
                'secondary_text' => 'Mitos! Infeksi HPV sering kali tidak bergejala pada tahap awal, sehingga pencegahan dan skrining dini sangat penting.',
                'category' => 'Skrining Dini',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 4,
                'prompt' => 'Menjaga daya tahan tubuh dengan gizi seimbang dan tidak merokok membantu menurunkan risiko kanker serviks.',
                'answer_bool' => true,
                'secondary_text' => 'Fakta! Sistem imun yang baik membantu tubuh melawan infeksi virus, sedangkan paparan asap rokok meningkatkan risiko.',
                'category' => 'Gaya Hidup Sehat',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 5,
                'prompt' => 'Vaksinasi HPV bermanfaat untuk melindungi tubuh dari tipe HPV penyebab utama kanker serviks.',
                'answer_bool' => true,
                'secondary_text' => 'Fakta! Vaksin HPV bekerja melatih sistem imun membentuk perlindungan sebelum terpapar virus.',
                'category' => 'Vaksinasi HPV',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 6,
                'prompt' => 'Kanker serviks adalah penyakit keturunan yang pasti diturunkan dari orang tua ke anak.',
                'answer_bool' => false,
                'secondary_text' => 'Mitos! Kanker serviks terutama dipicu oleh infeksi HPV dan faktor risiko lain, bukan semata-mata penyakit keturunan.',
                'category' => 'Faktor Risiko',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 7,
                'prompt' => 'Deteksi dini seperti IVA atau Pap smear membantu menemukan perubahan sel sejak awal sebelum berkembang lebih jauh.',
                'answer_bool' => true,
                'secondary_text' => 'Fakta! Semakin dini perubahan sel terdeteksi, semakin besar peluang penanganan yang berhasil.',
                'category' => 'Skrining Dini',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MYTH_FACT,
                'sort_order' => 8,
                'prompt' => 'Jika sudah menerima vaksin HPV, pola hidup sehat tidak lagi diperlukan.',
                'answer_bool' => false,
                'secondary_text' => 'Mitos! Vaksinasi perlu tetap didampingi pola hidup bersih, gizi seimbang, bebas rokok, dan edukasi kesehatan berkelanjutan.',
                'category' => 'Pencegahan Terpadu',
                'is_active' => true,
            ],

            // Cocokkan Kartu (6 pasang)
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 1,
                'prompt' => 'Serviks',
                'answer_bool' => null,
                'secondary_text' => 'Bagian leher rahim pada sistem reproduksi wanita',
                'category' => 'serviks',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 2,
                'prompt' => 'Virus HPV',
                'answer_bool' => null,
                'secondary_text' => 'Virus penyebab utama infeksi pemicu kanker serviks',
                'category' => 'hpv',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 3,
                'prompt' => 'Vaksin HPV',
                'answer_bool' => null,
                'secondary_text' => 'Suntikan pencegahan agar tubuh kebal terhadap HPV',
                'category' => 'vaksin',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 4,
                'prompt' => 'Skrining Dini',
                'answer_bool' => null,
                'secondary_text' => 'Pemeriksaan awal seperti IVA atau Pap smear',
                'category' => 'skrining',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 5,
                'prompt' => 'Sistem Imun',
                'answer_bool' => null,
                'secondary_text' => 'Pertahanan tubuh untuk melawan infeksi virus',
                'category' => 'imun',
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_MEMORY_MATCH,
                'sort_order' => 6,
                'prompt' => 'Hindari Rokok',
                'answer_bool' => null,
                'secondary_text' => 'Langkah sehat untuk menekan risiko kerusakan sel',
                'category' => 'rokok',
                'is_active' => true,
            ],

            // Perisai Sehat (8 kartu)
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 1,
                'prompt' => 'Mengikuti program vaksinasi HPV sesuai anjuran tenaga kesehatan',
                'answer_bool' => true,
                'secondary_text' => 'Tepat! Vaksinasi HPV adalah salah satu perisai utama mencegah infeksi HPV risiko tinggi.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 2,
                'prompt' => 'Merokok atau sering terpapar asap rokok setiap hari',
                'answer_bool' => false,
                'secondary_text' => 'Termasuk faktor risiko! Zat berbahaya pada asap rokok melemahkan daya tahan lokal dan merusak sel serviks.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 3,
                'prompt' => 'Makan buah, sayur, dan makanan bergizi seimbang setiap hari',
                'answer_bool' => true,
                'secondary_text' => 'Tepat! Nutrisi seimbang mendukung sistem imun agar lebih kuat melawan infeksi.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 4,
                'prompt' => 'Mengabaikan keluhan kesehatan reproduksi dan malu bertanya ke tenaga kesehatan',
                'answer_bool' => false,
                'secondary_text' => 'Termasuk risiko! Segera berkonsultasi ke dokter atau puskesmas bila ada keluhan yang tidak biasa.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 5,
                'prompt' => 'Menjaga kebersihan organ reproduksi dengan cara yang aman dan tepat',
                'answer_bool' => true,
                'secondary_text' => 'Tepat! Kebersihan diri yang baik membantu menjaga kesehatan reproduksi remaja.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 6,
                'prompt' => 'Mempercayai informasi hoaks kesehatan tanpa memeriksa sumber tepercaya',
                'answer_bool' => false,
                'secondary_text' => 'Termasuk risiko! Selalu rujuk materi edukasi resmi seperti SEHATI, sekolah, atau tenaga kesehatan.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 7,
                'prompt' => 'Berolahraga rutin dan tidur cukup untuk menjaga imunitas tubuh',
                'answer_bool' => true,
                'secondary_text' => 'Tepat! Aktivitas fisik teratur dan istirahat cukup menjaga kebugaran dan daya tahan tubuh.',
                'category' => null,
                'is_active' => true,
            ],
            [
                'game_type' => self::TYPE_HEALTHY_SHIELD,
                'sort_order' => 8,
                'prompt' => 'Menunda skrining atau pemeriksaan saat sudah memasuki usia anjuran',
                'answer_bool' => false,
                'secondary_text' => 'Termasuk risiko! Skrining dini membantu mendeteksi masalah lebih cepat sebelum terlambat.',
                'category' => null,
                'is_active' => true,
            ],
        ];
    }
}
