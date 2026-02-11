<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appel_offres', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('title_en')->nullable();
            $table->text('description_en')->nullable();
            $table->enum('category', ['equipment', 'services', 'supplies', 'works']);
            $table->string('budget');
            $table->date('deadline');
            $table->date('publish_date');
            $table->enum('status', ['active', 'closed'])->default('active');
            $table->json('documents')->nullable(); // [{name: "...", size: "...", path: "..."}]
            $table->timestamps();
            
            $table->index('status');
            $table->index('deadline');
            $table->index('publish_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appel_offres');
    }
};
