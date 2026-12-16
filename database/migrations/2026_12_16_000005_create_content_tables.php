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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('module_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->default(5);
            $table->timestamps();
        });

        Schema::create('module_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->unsignedTinyInteger('card_number');
            $table->string('title');
            $table->text('body');
            $table->json('key_points')->nullable();
            $table->timestamps();

            $table->unique(['module_id', 'card_number']);
        });

        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->unsignedTinyInteger('question_number');
            $table->text('question');
            $table->json('options');
            $table->unsignedTinyInteger('correct_index');
            $table->text('explanation');
            $table->timestamps();

            $table->unique(['module_id', 'question_number']);
        });

        Schema::create('assessment_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('item_number')->unique();
            $table->text('statement');
            $table->unsignedTinyInteger('scale_min')->default(1);
            $table->unsignedTinyInteger('scale_max')->default(5);
            $table->json('scale_labels');
            $table->timestamps();
        });

        Schema::create('crossword_words', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('number');
            $table->enum('direction', ['mendatar', 'menurun']);
            $table->string('answer', 64);
            $table->text('clue');
            $table->unsignedSmallInteger('row')->nullable();
            $table->unsignedSmallInteger('col')->nullable();
            $table->timestamps();

            $table->unique(['number', 'direction']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crossword_words');
        Schema::dropIfExists('assessment_items');
        Schema::dropIfExists('quiz_questions');
        Schema::dropIfExists('module_cards');
        Schema::dropIfExists('modules');
    }
};
