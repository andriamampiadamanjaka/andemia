<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_showcase_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('page_key');
            $table->string('label_fr');
            $table->string('label_en');
            $table->string('title_fr');
            $table->string('title_en');
            $table->text('intro_fr')->nullable();
            $table->text('intro_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['page_key', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_showcase_sections');
    }
};
