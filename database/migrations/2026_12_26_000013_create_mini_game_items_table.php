<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mini_game_items', function (Blueprint $table) {
            $table->id();
            $table->string('game_type', 40);
            $table->unsignedInteger('sort_order')->default(1);
            $table->text('prompt');
            $table->boolean('answer_bool')->nullable();
            $table->text('secondary_text');
            $table->string('category', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['game_type', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mini_game_items');
    }
};
