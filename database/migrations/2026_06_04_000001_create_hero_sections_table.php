<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('badge_text')->nullable();
            $table->string('heading');
            $table->string('highlight_word_1')->nullable();
            $table->string('highlight_word_2')->nullable();
            $table->text('description')->nullable();
            $table->text('support_line')->nullable();
            $table->string('image_path')->nullable();
            $table->string('mobile_image_path')->nullable();
            $table->boolean('show_badge')->default(true);
            $table->boolean('show_description')->default(true);
            $table->boolean('show_stats')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
