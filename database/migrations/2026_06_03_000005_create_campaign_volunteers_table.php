<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained()->cascadeOnDelete();
            $table->string('assigned_role')->nullable();
            $table->string('assignment_status')->default('assigned');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['campaign_id', 'volunteer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_volunteers');
    }
};
