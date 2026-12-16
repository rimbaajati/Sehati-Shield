<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * TTS menjadi kuis tiap modul, sehingga kata dan progres perlu nomor modul.
 *
 * Migrasi ini idempoten: sebagian perubahan mungkin sudah terpasang bila
 * migrasi sebelumnya sempat gagal di tengah jalan (mis. karena foreign key).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('crossword_words', 'module_number')) {
            Schema::table('crossword_words', function (Blueprint $table) {
                $table->unsignedTinyInteger('module_number')->default(1)->after('id');
                $table->index('module_number');
            });
        }

        // Nomor kata kini unik per modul, bukan global.
        if ($this->hasIndex('crossword_words', 'crossword_words_number_direction_unique')) {
            Schema::table('crossword_words', function (Blueprint $table) {
                $table->dropUnique(['number', 'direction']);
            });
        }

        if (! $this->hasIndex('crossword_words', 'crossword_words_module_number_number_direction_unique')) {
            Schema::table('crossword_words', function (Blueprint $table) {
                $table->unique(['module_number', 'number', 'direction']);
            });
        }

        if (! Schema::hasColumn('game_progress', 'module_number')) {
            Schema::table('game_progress', function (Blueprint $table) {
                $table->unsignedTinyInteger('module_number')->default(1)->after('game_type');
            });
        }

        // Index unik lama tidak dapat dijatuhkan sendiri karena dipakai foreign key
        // user_id, jadi foreign key dilepas lebih dulu lalu dipasang kembali.
        if ($this->hasIndex('game_progress', 'game_progress_user_id_game_type_unique')) {
            Schema::table('game_progress', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropUnique(['user_id', 'game_type']);
            });

            Schema::table('game_progress', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }

        if (! $this->hasIndex('game_progress', 'game_progress_user_id_game_type_module_number_unique')) {
            Schema::table('game_progress', function (Blueprint $table) {
                $table->unique(['user_id', 'game_type', 'module_number']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('game_progress', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'game_type', 'module_number']);
            $table->unique(['user_id', 'game_type']);
            $table->dropColumn('module_number');
        });

        Schema::table('crossword_words', function (Blueprint $table) {
            $table->dropUnique(['module_number', 'number', 'direction']);
            $table->unique(['number', 'direction']);
            $table->dropColumn('module_number');
        });
    }

    private function hasIndex(string $table, string $indexName): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['name'] === $indexName) {
                return true;
            }
        }

        return false;
    }
};
