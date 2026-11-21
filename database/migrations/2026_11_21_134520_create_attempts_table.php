<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('correct');
            $table->unsignedSmallInteger('total');
            $table->unsignedTinyInteger('stars');
            $table->boolean('is_retry')->default(false);
            $table->timestamps();

            $table->index(['child_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
