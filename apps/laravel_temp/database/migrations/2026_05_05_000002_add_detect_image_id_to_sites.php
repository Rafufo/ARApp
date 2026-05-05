<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->string('detect_image_id')->nullable()->after('has_ar_content')
                ->comment('ID image record in DetectImage service');
            $table->timestamp('detect_image_synced_at')->nullable()->after('detect_image_id');
        });

        // Add recognition type to media enum
        // MySQL requires MODIFY COLUMN; we rebuild the enum list
        DB::statement("ALTER TABLE media MODIFY COLUMN type ENUM(
            'image','audio','video','document',
            'archive_photo','historical_map','texture','recognition','other'
        ) NOT NULL");
    }

    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['detect_image_id', 'detect_image_synced_at']);
        });
    }
};
