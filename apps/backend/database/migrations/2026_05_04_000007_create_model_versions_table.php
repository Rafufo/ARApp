<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_3d_id')->constrained('models_3d')->cascadeOnDelete();
            $table->string('version');
            $table->string('file_glb')->nullable();
            $table->string('file_usdz')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->text('changelog')->nullable();
            $table->boolean('is_current')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index('model_3d_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_versions');
    }
};
