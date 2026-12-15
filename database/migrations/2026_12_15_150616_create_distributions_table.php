<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->restrictOnDelete();
            $table->foreignId('beneficiary_id')->constrained()->restrictOnDelete();
            $table->dateTime('distributed_at');
            $table->foreignId('distributed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('draft')->index();
            $table->string('proof_path')->nullable();
            $table->timestamps();
            $table->unique(['activity_id', 'beneficiary_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
