<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhistleblowerMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'thread_id',
        'message',
        'attachment_path',
        'seen_status',
        'sent_at',
    ];

    // Remove encryption for sender_id

    // Encrypt message
    public function setMessageAttribute($value)
    {
        $this->attributes['message'] = encrypt($value);
    }
    public function getMessageAttribute($value)
    {
        return decrypt($value);
    }

    // Encrypt attachment_path
    public function setAttachmentPathAttribute($value)
    {
        $this->attributes['attachment_path'] = $value ? encrypt($value) : null;
    }
    public function getAttachmentPathAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }

    public function thread()
    {
        return $this->belongsTo(WhistleblowerThread::class, 'thread_id');
    }

    public function category()
    {
        return $this->thread->category();
    }

    // Removed sender() relation
}
