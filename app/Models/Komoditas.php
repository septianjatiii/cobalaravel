<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Harga;

class Komoditas extends Model
{
    use HasFactory;

    public function hargas()
    {
        return $this->hasMany(Harga::class);
    }
}
