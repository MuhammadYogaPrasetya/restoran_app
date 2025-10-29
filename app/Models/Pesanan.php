<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'meja_id', 'pelanggan_id', 'user_id', 'status', 'total'
    ];

    public function meja()
    {
        return $this->belongsTo(Meja::class);
    }

    // ✅ Gunakan ini untuk relasi ke tabel PesananItem
    public function items()
    {
        return $this->hasMany(PesananItem::class);
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
