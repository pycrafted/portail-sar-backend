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
        Schema::table('actualites', function (Blueprint $table) {
            $table->boolean('is_from_linkedin')->default(false)->after('linkedin_url');
            $table->string('linkedin_post_id', 255)->nullable()->unique()->after('is_from_linkedin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actualites', function (Blueprint $table) {
            $table->dropColumn(['is_from_linkedin', 'linkedin_post_id']);
        });
    }
};
