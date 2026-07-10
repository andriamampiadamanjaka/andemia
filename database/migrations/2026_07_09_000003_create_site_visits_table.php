<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table): void {
            $table->id();
            $table->string('visitor_hash', 64);
            $table->string('path');
            $table->string('method', 10)->default('GET');
            $table->string('referer')->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->timestamp('visited_at')->useCurrent();
            $table->timestamps();

            $table->index('visitor_hash');
            $table->index('visited_at');
            $table->index('path');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
