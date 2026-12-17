<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'hpv_vaccination_history')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('hpv_vaccination_history', 20)->nullable()->after('class_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'hpv_vaccination_history')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('hpv_vaccination_history');
            });
        }
    }
};
