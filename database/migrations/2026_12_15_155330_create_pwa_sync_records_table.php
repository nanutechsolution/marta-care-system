<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pwa_sync_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('client_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('entity_type', 64);
            $table->string('entity_client_id', 64)->nullable();
            $table->char('payload_hash', 64);
            $table->json('payload')->nullable();
            $table->string('status')->default('pending')->index();
            $table->nullableMorphs('server_record');
            $table->text('error_message')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pwa_sync_records');
    }
};
