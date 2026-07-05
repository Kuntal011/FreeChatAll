<?php

namespace App\Models;

use App\Observers\MessageObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([MessageObserver::class])]

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['message', 'sender_id', 'group_id', 'conversation_id','created_at','updated_at'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        // If the conversation relationship isn't loaded or it's a group chat, exit early
        if (! $this->relationLoaded('conversation') || ! $this->conversation) {
            return null;
        }

        // Return whichever user in the conversation is NOT the sender of this message
        return $this->conversation->user_id_1 === $this->sender_id
            ? $this->conversation->user_id_2
            : $this->conversation->user_id_1;

    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id')
            ->select('id', 'user_id_1', 'user_id_2');
    }

    public function messageAttachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }
}
