<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('status', ['belum_dibayar', 'sudah_dibayar'])->default('belum_dibayar')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->enum('status', ['open', 'ordered', 'served', 'paid'])->default('open')->change();
        });
    }
};
