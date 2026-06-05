<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('origin_press_sections', function (Blueprint $table): void {
            $table->id();
            $table->string('section_badge')->nullable();
            $table->string('section_heading');
            $table->text('short_description')->nullable();
            $table->string('story_title');
            $table->text('story_details');
            $table->string('image_path')->nullable();
            $table->string('external_link_label')->nullable();
            $table->string('external_link_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('origin_press_sections');
    }
};
