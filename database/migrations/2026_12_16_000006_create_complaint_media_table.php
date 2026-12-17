<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints');
            $table->enum('media_type', ['foto', 'video']);
            $table->string('file_name', 255);
            $table->string('file_path', 500);
            $table->string('mime_type', 50);
            $table->decimal('file_size_mb', 10, 2);
            $table->unsignedInteger('duration_seconds')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_media');
    }
};
