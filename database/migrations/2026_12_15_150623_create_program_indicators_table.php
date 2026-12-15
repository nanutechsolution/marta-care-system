<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('target_value', 19, 4);
            $table->string('unit')->nullable();
            $table->string('type')->default('output');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_indicators');
    }
};
