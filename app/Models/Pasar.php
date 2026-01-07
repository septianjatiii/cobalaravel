<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Harga;

class Pasar extends Model
{
    public function hargas()
    {
        return $this->hasMany(Harga::class);
    }
}
