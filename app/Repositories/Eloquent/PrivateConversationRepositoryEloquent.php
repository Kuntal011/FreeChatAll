<?php

namespace App\Repositories\Eloquent;

use App\Models\Conversation;
use App\Repositories\Contracts\PrivateConversationRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PrivateConversationRepositoryEloquent implements PrivateConversationRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function findPrivateConversation(int $id): Conversation
    {
        return Conversation::findOrfail($id);
    }

    public function createPrivateConversation(int $userOne, int $userTwo): Conversation
    {
        $userOne = min($userOne, $userTwo);
        $userTwo = max($userOne, $userTwo);

        return Conversation::create([
            'user_id_1' => $userOne,
            'user_id_2' => $userTwo,
        ]);
    }

    public function findBetweenUsers(int $userOne, int $userTwo): ?Conversation
    {
        [$userOne, $userTwo] = [
            min($userOne, $userTwo),
            max($userOne, $userTwo),
        ];

        return Conversation::query()
            // ->with([
            //     'user1',
            //     'user2',
            //     'lastMessage',
            // ])
            ->where(function ($q) use ($userOne, $userTwo) {
                $q->where('user_id_1', $userOne)->where('user_id_2', $userTwo);
            })
            ->orWhere(function ($q) use ($userOne, $userTwo) {
                $q->where('user_id_1', $userTwo)->where('user_id_2', $userOne);
            })
            ->first();
    }

    public function deletePrivateConversation(int $conversationId): bool
    {
        return Conversation::destroy($conversationId);
    }

    public function updateLastMessage(int $conversationId, int $messageId): bool
    {
        return Conversation::query()
            ->where('id', $conversationId)
            ->update(['last_message_id' => $messageId]) > 0;
    }

    public function isLastMessage(int $conversationId, int $messageId): bool
    {
        $conversation = Conversation::findOrFail($conversationId);

        return $conversation->last_message_id === $messageId;
    }

    public function blockUser(int $userId, int $blockedUserId): bool
    {
        return DB::table('blocked_user')
            ->insertOrIgnore([
                'user_id' => $userId,
                'blocked_user_id' => $blockedUserId,
                'created_at' => now(),
                'updated_at' => now(),
            ]) > 0;
    }

    public function unblockUser(int $userId, int $blockedUserId): bool
    {
        return DB::table('blocked_user')
            ->where('user_id', $userId)
            ->where('blocked_user_id', $blockedUserId)
            ->delete() > 0;

    }

    public function isBlockedByMeAt(int $userId, int $targetUserId): ?string
    {
        return DB::table('blocked_user')
            ->where('user_id', $userId)
            ->where('blocked_user_id', $targetUserId)
            ->value('created_at');
    }

    public function isBlockedByMe(int $userId, int $targetUserId): bool
    {
        return DB::table('blocked_user')
            ->where('user_id', $userId)
            ->where('blocked_user_id', $targetUserId)
            ->exists();
    }

    public function amIBlockedAt(int $userId, int $targetUserId): ?string
    {
        return DB::table('blocked_user')
            ->where('user_id', $targetUserId)
            ->where('blocked_user_id', $userId)
            ->value('created_at');
    }

    public function getBlockStatus(
        int $userId,
        int $targetUserId
    ): array {
        $blocks = DB::table('blocked_user')
            ->where(function ($query) use ($userId, $targetUserId) {
                $query->where('user_id', $userId)
                    ->where('blocked_user_id', $targetUserId);
            })
            ->orWhere(function ($query) use ($userId, $targetUserId) {
                $query->where('user_id', $targetUserId)
                    ->where('blocked_user_id', $userId);
            })
            ->get();

        return [
            'is_blocked_by_me_at' => $blocks
                ->first(
                    fn ($row) => $row->user_id == $userId &&
                    $row->blocked_user_id == $targetUserId
                )?->created_at ?? null,

            'am_i_blocked_at' => $blocks
                ->first(
                    fn ($row) => $row->user_id == $targetUserId &&
                    $row->blocked_user_id == $userId
                )?->created_at ?? null,
        ];
    }

    public function getOtherUserId(int $userOneId, int $conversationId): int
    {
        $conversation = Conversation::query()
            ->select(['user_id_1', 'user_id_2'])
            ->findOrFail($conversationId);

        return $conversation->user_id_1 === $userOneId
            ? $conversation->user_id_2
            : $conversation->user_id_1;
    }
}
