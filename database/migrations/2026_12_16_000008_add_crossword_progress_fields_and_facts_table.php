<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_progress', function (Blueprint $table) {
            if (! Schema::hasColumn('game_progress', 'hints_used')) {
                $table->unsignedInteger('hints_used')->default(0)->after('saved_entries');
            }

            if (! Schema::hasColumn('game_progress', 'revealed')) {
                $table->boolean('revealed')->default(false)->after('hints_used');
            }
        });

        Schema::create('crossword_facts', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('urutan')->unique();
            $table->text('teks');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crossword_facts');

        Schema::table('game_progress', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('game_progress', 'hints_used')) {
                $columns[] = 'hints_used';
            }
            if (Schema::hasColumn('game_progress', 'revealed')) {
                $columns[] = 'revealed';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
