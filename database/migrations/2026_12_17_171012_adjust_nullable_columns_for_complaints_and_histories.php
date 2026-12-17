
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->enum('priority', [
                'rendah',
                'sedang',
                'tinggi',
            ])->nullable()->change();
        });

        Schema::table('complaint_histories', function (Blueprint $table) {
            $table->enum('old_status', [
                'menunggu_verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->enum('priority', [
                'rendah',
                'sedang',
                'tinggi',
            ])->nullable(false)->change();
        });

        Schema::table('complaint_histories', function (Blueprint $table) {
            $table->enum('old_status', [
                'menunggu_verifikasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->nullable(false)->change();
        });
    }
};
