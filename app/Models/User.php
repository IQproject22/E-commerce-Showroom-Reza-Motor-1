<?php

namespace App\Models;

use App\Models\cart;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'password',
        'phone',
        'address',
        'role_id', // <-- TAMBAHKAN INI
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Set default attribute values.
     *
     * @var array
     */
    protected $attributes = [
        'role_id' => 2, // Default role adalah Marketing/User biasa
    ];

    public function cartItems()
    {
        return $this->hasMany(cart::class);
    }
}
