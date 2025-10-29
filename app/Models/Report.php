<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Report extends Model
{
    // tidak ada tabel
    protected $table = null;
    public $timestamps = false;

    // fungsi untuk ambil data laporan
    public static function getLaporanHarian()
    {
        return DB::table('transaksis')
            ->select(DB::raw('DATE(created_at) as tanggal'), DB::raw('SUM(total) as total'))
            ->groupBy('tanggal')
            ->orderBy('tanggal','desc')
            ->get();
    }

    public static function getLaporanBulanan()
    {
        return DB::table('transaksis')
            ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(total) as total'))
            ->groupBy('bulan')
            ->orderBy('bulan','desc')
            ->get();
    }
}
