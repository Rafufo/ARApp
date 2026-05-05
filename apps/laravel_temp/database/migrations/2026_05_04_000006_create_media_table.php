<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->nullable()->constrained('sites')->cascadeOnDelete();
            $table->foreignId('historical_phase_id')->nullable()->constrained('historical_phases')->nullOnDelete();
            $table->foreignId('model_3d_id')->nullable()->constrained('models_3d')->nullOnDelete();
            $table->foreignId('hotspot_id')->nullable()->constrained('hotspots')->nullOnDelete();
            $table->enum('type', [
                'image', 'audio', 'video', 'document',
                'archive_photo', 'historical_map', 'texture', 'other',
            ]);
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->integer('sort_order')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamps();

            $table->index('site_id');
            $table->index('historical_phase_id');
            $table->index('model_3d_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
