<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->string('page_id')->unique();
            $table->string('route_key')->unique();
            $table->json('label_json');
            $table->json('icon_json')->nullable();
            $table->json('badge_json')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('requires_auth')->default(false);
            $table->boolean('geo_gate')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');
    }
};
