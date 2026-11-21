<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worksheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->boolean('show_key')->default(false);
            $table->timestamps();
        });

        Schema::create('worksheet_question', function (Blueprint $table) {
            $table->foreignId('worksheet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position');

            $table->primary(['worksheet_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worksheet_question');
        Schema::dropIfExists('worksheets');
    }
};
