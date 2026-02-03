<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ecommer extends Model
{
    use HasFactory;
    public function brandmobil() : BelongsTo
    {
        return $this->belongsTo(brandmobil::class, 'brandmobil_id', 'id');
    }
}
