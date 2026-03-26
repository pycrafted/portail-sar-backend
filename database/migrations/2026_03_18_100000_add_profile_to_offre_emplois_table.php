<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->json('profile')->nullable()->after('missions_en');
            $table->json('profile_en')->nullable()->after('profile');
        });
    }

    public function down(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->dropColumn(['profile', 'profile_en']);
        });
    }
};
