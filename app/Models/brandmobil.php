<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class brandmobil extends Model
{
    use HasFactory;
    protected $table = 'brandmobils';
    protected $guarded = ['id'];
    protected $fillable = ['nama'];


     public function modelmobils()
    {
        return $this->hasMany(modelmobil::class);
    }

    public function customers()
    {
        return $this->hasMany(customer::class);
    }
}
