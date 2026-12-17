<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_code', 30)->unique();

            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('location_id')->constrained('locations');
            $table->foreignId('assigned_to_user_id')
                ->nullable()
                ->constrained('users');

            $table->string('title', 150);
            $table->text('description');
            $table->string('location_detail', 150)->nullable();
            $table->enum('status', [
                'menunggu_verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ]);
            $table->enum('priority', ['rendah', 'sedang', 'tinggi']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
