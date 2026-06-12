<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Schema for the affiliate application directory listings.
 *
 * Each row represents a single promotable app (e.g. a referral/earning app)
 * surfaced on the public marketing site and managed from the admin panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apps', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('title', 255);
            $table->string('slug', 255)->unique()->index();
            $table->string('logo_path', 255)->nullable();

            $table->decimal('signup_bonus', 10, 2)->default(0.00);
            $table->decimal('min_withdrawal', 10, 2)->default(100.00);
            $table->decimal('rating', 3, 2)->default(4.50);

            // Stored as a display string (e.g. "10K", "1M+") rather than an integer.
            $table->string('download_count', 50)->default('10K');

            $table->text('download_url');
            $table->longText('review_text')->nullable();

            $table->boolean('is_hot')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};
