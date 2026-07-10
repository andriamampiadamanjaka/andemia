<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_showcase_packs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('travel_showcase_section_id')->constrained()->cascadeOnDelete();
            $table->string('title_fr');
            $table->string('title_en');
            $table->string('price_fr')->nullable();
            $table->string('price_en')->nullable();
            $table->string('duration_fr')->nullable();
            $table->string('duration_en')->nullable();
            $table->string('group_size_fr')->nullable();
            $table->string('group_size_en')->nullable();
            $table->string('season_fr')->nullable();
            $table->string('season_en')->nullable();
            $table->string('theme_fr')->nullable();
            $table->string('theme_en')->nullable();
            $table->string('subtitle_fr')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->text('description_fr')->nullable();
            $table->text('description_en')->nullable();
            $table->json('highlights_fr')->nullable();
            $table->json('highlights_en')->nullable();
            $table->json('itinerary_fr')->nullable();
            $table->json('itinerary_en')->nullable();
            $table->string('media_path')->nullable();
            $table->string('media_type')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_showcase_packs');
    }
};
