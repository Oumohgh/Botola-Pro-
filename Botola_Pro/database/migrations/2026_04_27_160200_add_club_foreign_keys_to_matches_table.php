<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            // A match has two clubs: home and away.
            $table->foreignId('home_club_id')
                ->nullable()
                ->after('id')
                ->constrained('clubs')
                ->nullOnDelete();

            $table->foreignId('away_club_id')
                ->nullable()
                ->after('home_club_id')
                ->constrained('clubs')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropForeign(['home_club_id']);
            $table->dropForeign(['away_club_id']);
            $table->dropColumn(['home_club_id', 'away_club_id']);
        });
    }
};
