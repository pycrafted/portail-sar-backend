<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appel_offres', function (Blueprint $table) {
            $table->string('budget')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('appel_offres', function (Blueprint $table) {
            $table->string('budget')->nullable(false)->default('')->change();
        });
    }
};
