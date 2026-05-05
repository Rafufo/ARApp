<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ar_anchors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->foreignId('historical_phase_id')->nullable()->constrained('historical_phases')->nullOnDelete();
            $table->foreignId('model_3d_id')->nullable()->constrained('models_3d')->nullOnDelete();
            $table->string('name');
            $table->enum('anchor_type', [
                'image_marker', 'object_marker', 'geospatial',
                'manual_alignment', 'plane_anchor', 'qr_marker', 'vps',
            ]);
            $table->string('provider')->nullable();
            $table->string('external_anchor_id')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('altitude', 10, 2)->nullable();
            $table->decimal('heading', 10, 4)->nullable();
            $table->decimal('pitch', 10, 4)->nullable();
            $table->decimal('roll', 10, 4)->nullable();
            $table->decimal('position_x', 12, 6)->default(0);
            $table->decimal('position_y', 12, 6)->default(0);
            $table->decimal('position_z', 12, 6)->default(0);
            $table->decimal('rotation_x', 12, 6)->default(0);
            $table->decimal('rotation_y', 12, 6)->default(0);
            $table->decimal('rotation_z', 12, 6)->default(0);
            $table->decimal('scale_x', 12, 6)->default(1);
            $table->decimal('scale_y', 12, 6)->default(1);
            $table->decimal('scale_z', 12, 6)->default(1);
            $table->string('marker_image')->nullable();
            $table->decimal('marker_width', 10, 4)->nullable();
            $table->decimal('marker_height', 10, 4)->nullable();
            $table->string('reference_object_file')->nullable();
            $table->string('qr_value')->nullable();
            $table->decimal('accuracy', 10, 4)->nullable();
            $table->decimal('confidence', 5, 2)->nullable();
            $table->json('calibration_data')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('site_id');
            $table->index('historical_phase_id');
            $table->index('model_3d_id');
            $table->index('status');
            $table->index('is_active');
            $table->index('anchor_type');
            $table->index('latitude');
            $table->index('longitude');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ar_anchors');
    }
};
