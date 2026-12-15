<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->char('nik_hash', 64)->nullable()->unique();
            $table->text('nik_encrypted')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->foreignId('village_id')->nullable()->constrained()->nullOnDelete();
            $table->text('address_detail')->nullable();
            $table->unsignedInteger('household_size')->nullable();
            $table->string('verification_status')->default('belum_terverifikasi')->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
