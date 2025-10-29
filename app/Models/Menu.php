<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'harga',
        'foto',
        'status',
    ];

    public function pesananItems()
    {
        return $this->hasMany(PesananItem::class);
    }
}
