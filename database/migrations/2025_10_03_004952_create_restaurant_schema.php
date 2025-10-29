<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // USERS (custom auth)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable(); // <== INI WAJIB ADA
            $table->string('password');
            $table->enum('role', ['administrator', 'waiter', 'kasir', 'owner'])->default('waiter');
            $table->rememberToken();
            $table->timestamps();
        });

        // PELANGGAN
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        // MEJA
        Schema::create('mejas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->enum('status', ['available', 'occupied'])->default('available');
            $table->timestamps();
        });

        // MENU
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga')->default(0);
            $table->unsignedInteger('stok')->default(0);
             $table->string('foto')->nullable();
            $table->timestamps();
        }); 

        // PESANAN (order header)
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meja_id')->nullable()->constrained('mejas')->nullOnDelete();
            $table->foreignId('pelanggan_id')->nullable()->constrained('pelanggans')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // waiter who took the order
            $table->enum('status', ['sudah_bayar', 'belum_dibayar'])->default('belum_dibayar');
            $table->timestamps();
        });

        // PESANAN ITEMS (detail)
        Schema::create('pesanan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->unsignedInteger('qty')->default(1);
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('subtotal')->virtualAs('qty * price'); // Note: virtualAs requires DB support (MySQL >= 5.7). If not supported, omit and compute in app.
            $table->timestamps();
        });

        // TRANSAKSI (payment)
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanans')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // kasir
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('bayar')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->timestamps();
        });

        // Stored Procedure: laporan transaksi antara 2 tanggal
        // Hapus dulu jika ada, lalu buat
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_laporan_transaksi');
        DB::unprepared("
            CREATE PROCEDURE sp_laporan_transaksi(IN startDate DATE, IN endDate DATE)
            BEGIN
                SELECT t.id as transaksi_id,
                       DATE(t.created_at) as tanggal,
                       p.id as pesanan_id,
                       u.name as kasir,
                       SUM(pi.qty * pi.price) as subtotal,
                       t.total,
                       t.bayar,
                       t.kembalian
                FROM transaksis t
                JOIN pesanans p ON p.id = t.pesanan_id
                LEFT JOIN users u ON u.id = t.user_id
                LEFT JOIN pesanan_items pi ON pi.pesanan_id = p.id
                WHERE DATE(t.created_at) BETWEEN startDate AND endDate
                GROUP BY t.id, DATE(t.created_at), p.id, u.name, t.total, t.bayar, t.kembalian
                ORDER BY t.created_at DESC;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_laporan_transaksi');
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('pesanan_items');
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('menus');
        Schema::dropIfExists('mejas');
        Schema::dropIfExists('pelanggans');
        Schema::dropIfExists('users');
    }
};
