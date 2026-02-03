<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;
    protected $fillable = ['customer_id', 'marketing_id', 'modelmobil_id', 'status'];

    public function customer() { return $this->belongsTo(User::class, 'customer_id'); }
    public function marketing() { return $this->belongsTo(User::class, 'marketing_id'); }
    public function modelmobil() { return $this->belongsTo(modelmobil::class, 'modelmobil_id'); }
    public function messages() { return $this->hasMany(Message::class); }
    public function lastMessage() { return $this->hasOne(Message::class)->latest(); }
    public function unreadMessagesCount($userId) {
        return $this->messages()->where('sender_id', '!=', $userId)->where('is_read', false)->count();
    }
}
