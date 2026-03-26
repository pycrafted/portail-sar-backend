<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->string('detail_url')->nullable()->after('profile_en');
        });
    }

    public function down(): void
    {
        Schema::table('offre_emplois', function (Blueprint $table) {
            $table->dropColumn('detail_url');
        });
    }
};
