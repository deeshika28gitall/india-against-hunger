<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('origin_press_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('origin_press_section_id')->constrained('origin_press_sections')->cascadeOnDelete();
            $table->string('label');
            $table->string('url');
            $table->string('icon_class')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (! Schema::hasTable('origin_press_sections')) {
            return;
        }

        $sections = DB::table('origin_press_sections')
            ->select('id', 'external_link_label', 'external_link_url')
            ->whereNotNull('external_link_url')
            ->get();

        foreach ($sections as $section) {
            $label = trim((string) ($section->external_link_label ?? ''));
            $url = trim((string) ($section->external_link_url ?? ''));

            if ($url === '') {
                continue;
            }

            $exists = DB::table('origin_press_links')
                ->where('origin_press_section_id', $section->id)
                ->where('url', $url)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('origin_press_links')->insert([
                'origin_press_section_id' => $section->id,
                'label' => $label !== '' ? $label : 'Open link',
                'url' => $url,
                'sort_order' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('origin_press_links');
    }
};
