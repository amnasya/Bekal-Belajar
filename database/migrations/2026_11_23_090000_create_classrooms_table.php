<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->unsignedTinyInteger('grade');
            $table->string('code', 6)->unique();
            $table->timestamps();
        });

        Schema::create('child_classroom', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['child_id', 'classroom_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_classroom');
        Schema::dropIfExists('classrooms');
    }
};
