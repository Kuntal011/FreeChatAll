<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversationPreview extends Model
{
    use HasFactory;

    protected $table = 'conversation_previews';

    protected $fillable = [
        'user_id',
        'group_id',
        'conversation_id',
        'type',
        'last_read_message_id',
        'unread_count',
        'is_muted',
    ];

    protected $casts = [
        // 'is_admin' => 'boolean',
        'can_send_messages' => 'boolean',
        'is_blocked_by_me' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function conversation()
    {
        // return $this->belongsTo(Conversation::class);
        return $this->belongsTo(Conversation::class)
            ->select('id','user_id_1','user_id_2','last_message_id');
    }

    public function group()
    {
        // return $this->belongsTo(Group::class);
         return $this->belongsTo(Group::class)
            ->select('id','name','avatar','last_message_id');
    }

    // public function conversationLastMessage()
    // {
    //     // 🌟 Link directly to the single message cached via the parent conversation table
    //     return $this->hasOneThrough(
    //         Message::class,
    //         Conversation::class,
    //         'id',               // Foreign key on conversations table (ConversationPreview->conversation_id)
    //         'id',               // Foreign key on messages table (Conversation->last_message_id)
    //         'conversation_id',  // Local key on conversation_previews table
    //         'last_message_id'   // Local key on conversations table
    //     )->select(['messages.id', 'messages.conversation_id', 'messages.message', 'messages.created_at']);
    // }

    // public function groupLastMessage()
    // {
    //     // 🌟 Link directly to the single message cached via the parent group table
    //     return $this->hasOneThrough(
    //         Message::class,
    //         Group::class,
    //         'id',               // Foreign key on groups table (ConversationPreview->group_id)
    //         'id',               // Foreign key on messages table (Group->last_message_id)
    //         'group_id',         // Local key on conversation_previews table
    //         'last_message_id'   // Local key on groups table
    //     )->select(['messages.id', 'messages.group_id', 'messages.message', 'messages.created_at']);
    // }
}
