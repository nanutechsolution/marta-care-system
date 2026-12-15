<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitoring_plan_id')->constrained()->cascadeOnDelete();
            $table->dateTime('visited_at');
            $table->foreignId('village_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('visited_by')->nullable()->constrained('employees')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->json('photo_document_ids')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_visits');
    }
};
