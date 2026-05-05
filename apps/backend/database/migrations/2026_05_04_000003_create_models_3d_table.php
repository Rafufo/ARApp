<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('models_3d', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('historical_phase_id')->nullable()->constrained('historical_phases')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->longText('description')->nullable();
            $table->string('file_glb')->nullable();
            $table->string('file_gltf')->nullable();
            $table->string('file_usdz')->nullable();
            $table->string('file_fbx_original')->nullable();
            $table->string('source_file')->nullable();
            $table->string('thumbnail')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type')->nullable();
            $table->string('version')->default('1.0.0');
            $table->integer('polygons_count')->nullable();
            $table->string('texture_size')->nullable();
            $table->boolean('mobile_optimized')->default(false);
            $table->boolean('draco_compressed')->default(false);
            $table->decimal('scale_x', 12, 6)->default(1);
            $table->decimal('scale_y', 12, 6)->default(1);
            $table->decimal('scale_z', 12, 6)->default(1);
            $table->decimal('default_opacity', 4, 2)->default(1);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('site_id');
            $table->index('historical_phase_id');
            $table->index('status');
            $table->index('is_active');
            $table->index('slug');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('models_3d');
    }
};
