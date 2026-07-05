<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    public function sendToGroup(User $user, int $groupId): bool
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->where('can_send_messages', true)
            ->exists();
    }

    public function sendToConversation(User $user, int $conversationId): bool
    {
        return Conversation::query()
            ->where('id', $conversationId)
            ->where(function ($query) use ($user) {
                $query->where('user_id_1', $user->id)
                    ->orWhere('user_id_2', $user->id);
            })
            ->exists();
    }

    public function deleteMessage(User $user, int $messageId): bool
    {
        return Message::query()
            ->where('id', $messageId)
            ->where('sender_id', $user->id)
            ->exists();
    }
}
