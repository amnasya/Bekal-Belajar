<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_module', function (Blueprint $table) {
            $table->foreignId('child_id')->constrained()->cascadeOnDelete();
            $table->foreignId('module_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['child_id', 'module_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_module');
    }
};
