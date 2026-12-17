<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained('complaints');
            $table->foreignId('changed_by_user_id')->constrained('users');
            $table->enum('old_status', [
                'menunggu_verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ]);
            $table->enum('new_status', [
                'menunggu_verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ]);
            $table->text('note');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_histories');
    }
};
