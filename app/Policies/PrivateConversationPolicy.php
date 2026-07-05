<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PrivateConversationPolicy
{

    /**
     * Determine whether the user can update or delete  the model.
     */
    public function isUserPartOfPrivateConversation(User $user, int $conversationId): bool
    {
        return Conversation::query()
            ->where('id', $conversationId)
            ->where(function ($query) use ($user) {
                $query->where('user_id_1', $user->id)
                    ->orWhere('user_id_2', $user->id);
            })
            ->exists();
    }

    public function isBlocked(User $user, int $blockUserId)
    {
        return DB::table('blocked_user')
            ->where('user_id', $user->id)
            ->where('blocked_user_id', $blockUserId)
            ->exists();
    }

}
