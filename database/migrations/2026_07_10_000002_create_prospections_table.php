<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('contact_message_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('section')->nullable();
            $table->string('pack')->nullable();
            $table->unsignedInteger('number_of_people')->nullable();
            $table->date('arrival_date')->nullable();
            $table->text('message')->nullable();
            $table->boolean('has_been_contacted')->default(false);
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospections');
    }
};
