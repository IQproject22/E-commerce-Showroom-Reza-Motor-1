<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    use HasFactory;
    protected $fillable = ['conversation_id', 'sender_id', 'message_type', 'content', 'file_path', 'file_name', 'file_size', 'is_read'];
    protected $casts = ['is_read' => 'boolean'];

    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function getFileUrlAttribute() { return $this->file_path ? Storage::url($this->file_path) : null; }
    public function getFormattedFileSizeAttribute() { /* ... kode format ukuran file ... */ }
    public function isImage() { return $this->message_type === 'image'; }
    public function isVideo() { return $this->message_type === 'video'; }
    public function isDocument() { return $this->message_type === 'document'; }
    public function isText() { return $this->message_type === 'text'; }
}
