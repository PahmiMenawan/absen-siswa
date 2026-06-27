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
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropColumn([
                'foto_pulang',
                'lat',
                'lng',
                'jam_pulang',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->string('foto_pulang')->nullable();
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->time('jam_pulang')->nullable();
        });
    }
};