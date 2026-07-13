<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_page_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_page_id')->constrained('content_pages')->cascadeOnDelete();
            $table->string('locale', 10);
            $table->string('title');
            $table->json('blocks_json');
            $table->json('seo_json')->nullable();
            $table->timestamps();

            $table->unique(['content_page_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_page_translations');
    }
};
