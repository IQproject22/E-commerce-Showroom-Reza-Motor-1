<?php

namespace App\Models;

use App\Models\brandmobil;
use App\Models\modelmobil;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class customer extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'customer';
    protected $guarded = ['id'];
    protected $fillable = [
        'nama',
        'brandmobil_id',
        'modelmobil_id',
        'transmisi',
        'tahun',
        'warna',
        'platnomor',
        'status',
        'nohp',
        'foto'
    ];

    public function brandmobil() : BelongsTo
    {
        return $this->belongsTo(brandmobil::class);
    }

    public function modelmobil()
    {
        return $this->belongsTo(modelmobil::class);
    }

    public function marketing()
    {
        // Relasi ke User::class menggunakan foreign key 'marketing_id'
        return $this->belongsTo(User::class, 'marketing_id');
    }
}
