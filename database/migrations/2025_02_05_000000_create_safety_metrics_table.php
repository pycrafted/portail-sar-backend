<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('safety_metrics', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('days_without_accident')->default(0);
            $table->date('last_incremented_at')->nullable();
            $table->timestamps();
        });

        // Valeur initiale
        DB::table('safety_metrics')->insert([
            'days_without_accident' => 3269,
            'last_incremented_at' => now()->toDateString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('safety_metrics');
    }
};
