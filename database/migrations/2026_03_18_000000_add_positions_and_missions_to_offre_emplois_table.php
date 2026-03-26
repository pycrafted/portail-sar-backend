<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->unsignedInteger('positions_count')->default(1)->after('deadline');
            $table->json('missions')->nullable()->after('positions_count');
            $table->json('missions_en')->nullable()->after('missions');
        });
    }

    public function down(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->dropColumn(['positions_count', 'missions', 'missions_en']);
        });
    }
};
