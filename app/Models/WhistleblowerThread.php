<?php

namespace App\Models;

use App\Models\Thread\ThreadCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class WhistleblowerThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient_id',
        'category_id',
        'subject',
        'status',
        'sender_token', // anonymous access token
    ];

    public function category()
    {
        return $this->belongsTo(ThreadCategory::class, 'category_id');
    }

    // Removed sender() relation
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    // Encrypt subject
    public function setSubjectAttribute($value)
    {
        $this->attributes['subject'] = encrypt($value);
    }
    public function getSubjectAttribute($value)
    {
        return decrypt($value);
    }

    public function messages()
    {
        return $this->hasMany(WhistleblowerMessage::class, 'thread_id');
    }
}
