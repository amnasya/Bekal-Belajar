<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->text('body');
            $table->json('options')->nullable();
            $table->json('answer');
            $table->text('explanation')->nullable();
            $table->string('difficulty', 10)->default('easy');
            $table->timestamps();

            $table->index(['module_id', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
