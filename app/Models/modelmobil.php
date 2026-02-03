<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class modelmobil extends Model
{
    use HasFactory;

    protected $table = 'modelmobil';

    protected $fillable = [
        'nama',
        'brandmobil_id',
        'transmisi',
        'bahanbakar',
        'kilometer',
        'hargajual',
        'hargamodal',
        'bahanbakar',
        'tahun',
        'warna',
        'platnomor',
        'foto',
        'deskripsi',
    ];

    //     /**
    //  * The attributes that should be cast.
    //  *
    //  * @var array
    //  */
    // protected $casts = [
    //     'harga' => 'integer', // TAMBAHKAN BARIS INI
    // ];

    public function brandmobil() : BelongsTo
    {
        return $this->belongsTo(brandmobil::class);
    }

    public function customers()
    {
        return $this->hasMany(customer::class);
    }
}
