<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $fillable = ['nama'];


    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}

    