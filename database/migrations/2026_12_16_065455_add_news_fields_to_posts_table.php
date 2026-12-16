<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('category')->nullable()->index()->after('slug');
            $table->text('excerpt')->nullable()->after('body');
            $table->string('seo_title')->nullable()->after('excerpt');
            $table->string('seo_description')->nullable()->after('seo_title');
            $table->json('gallery')->nullable()->after('cover_path');
            $table->unsignedInteger('views_count')->default(0)->after('gallery');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['category', 'excerpt', 'seo_title', 'seo_description', 'gallery', 'views_count']);
        });
    }
};
