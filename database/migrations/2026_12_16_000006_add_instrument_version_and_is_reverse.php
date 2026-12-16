<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->string('instrument_version', 64)
                ->default('placeholder-0')
                ->after('type');
        });

        Schema::table('assessment_items', function (Blueprint $table) {
            $table->boolean('is_reverse')
                ->default(false)
                ->after('statement');
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn('instrument_version');
        });

        Schema::table('assessment_items', function (Blueprint $table) {
            $table->dropColumn('is_reverse');
        });
    }
};
