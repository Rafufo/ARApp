<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hotspots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('historical_phase_id')->nullable()->constrained('historical_phases')->nullOnDelete();
            $table->foreignId('model_3d_id')->nullable()->constrained('models_3d')->nullOnDelete();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->decimal('position_x', 12, 6)->default(0);
            $table->decimal('position_y', 12, 6)->default(0);
            $table->decimal('position_z', 12, 6)->default(0);
            $table->string('icon')->nullable();
            $table->string('media_type')->nullable();
            $table->string('media_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('site_id');
            $table->index('historical_phase_id');
            $table->index('model_3d_id');
            $table->index('status');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotspots');
    }
};
