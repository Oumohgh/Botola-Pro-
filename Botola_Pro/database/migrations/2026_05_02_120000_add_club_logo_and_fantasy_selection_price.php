<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('name');
        });

        Schema::table('fantasy_selections', function (Blueprint $table) {
            $table->decimal('price_paid', 15, 2)->default(0)->after('player_id');
        });

        Schema::table('fantasy_selections', function (Blueprint $table) {
            $table->unique(['fantasy_team_id', 'player_id']);
        });
    }

    public function down(): void
    {
        Schema::table('fantasy_selections', function (Blueprint $table) {
            $table->dropUnique(['fantasy_team_id', 'player_id']);
        });

        Schema::table('fantasy_selections', function (Blueprint $table) {
            $table->dropColumn('price_paid');
        });

        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn('logo');
        });
    }
};
