<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('module_progress', function (Blueprint $table) {
            $table->unsignedTinyInteger('furthest_card')
                ->default(1)
                ->after('last_card');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->unsignedSmallInteger('total_questions')
                ->default(0)
                ->after('score');
        });
    }

    public function down(): void
    {
        Schema::table('module_progress', function (Blueprint $table) {
            $table->dropColumn('furthest_card');
        });

        Schema::table('quiz_attempts', function (Blueprint $table) {
            $table->dropColumn('total_questions');
        });
    }
};
