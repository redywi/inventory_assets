<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class);
    }
}
