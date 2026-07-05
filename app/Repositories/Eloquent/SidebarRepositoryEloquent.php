<?php

namespace App\Repositories\Eloquent;

use App\Models\ConversationPreview;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SidebarRepositoryEloquent implements SidebarRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getSidebarForUser(int $userId): Collection
    {
       
        $previews = ConversationPreview::query()
            ->select([
                'id',
                'user_id',
                'conversation_id',
                'group_id',
                'type',
                'last_read_message_id',
                'unread_count',
                'is_muted',
                'updated_at',
            ])
            ->where('user_id', $userId)
            ->with([
                'conversation:id,user_id_1,user_id_2,last_message_id',
                'conversation.user1:id,name,avatar',
                'conversation.user2:id,name,avatar',
                'conversation.lastMessage:id,message,created_at,sender_id',
                'group:id,name,avatar,last_message_id',
                'group.lastMessage:id,message,created_at,sender_id',
            ])
            ->orderByDesc('updated_at')
            ->get();

        return $previews;
    }

    public function createConversationPreview(array $data): ConversationPreview
    {
        return ConversationPreview::create($data);
    }

    public function deletePrivatePreview(int $ownerId, int $conversationId): bool
    {
        return ConversationPreview::query()
            ->where('user_id', $ownerId)
            ->where('conversation_id', $conversationId)
            ->delete();

    }

    public function deleteGroupPreview(int $ownerId, int $groupId): bool
    {
        return ConversationPreview::query()
            ->where('user_id', $ownerId)
            ->where('group_id', $groupId)
            ->delete();
    }

    public function blockUser(int $ownerId, int $conversationId): bool
    {
        return false;
    }

    public function unblockUser(int $ownerId, int $conversationId): bool
    {
        return false;
    }

    public function changeGroupRole(int $ownerId, int $groupId): bool
    {
        return false;
    }

    public function deleteAllPreviewForGroup(
        int $groupId
    ): bool {
        return DB::table('conversation_previews')
            ->where('group_id', $groupId)
            ->delete() > 0;
    }

    public function getPrivateConversationPreviewForId(int $userId, int $conversationId): ?ConversationPreview
    {
       $previews = ConversationPreview::query()
            ->select([
                'id',
                'user_id',
                'conversation_id',
                'group_id',
                'type',
                'last_read_message_id',
                'unread_count',
                'is_muted',
                'updated_at',
            ])
            ->where('user_id', $userId)
            ->where('conversation_id',$conversationId)
            ->with([
                'conversation:id,user_id_1,user_id_2,last_message_id',
                'conversation.user1:id,name,avatar',
                'conversation.user2:id,name,avatar',
                'conversation.lastMessage:id,message,created_at,sender_id',
                // 'group:id,name,avatar,last_message_id',
                // 'group.lastMessage:id,message,created_at,sender_id',
            ])
            ->orderByDesc('updated_at')
            ->first();

        return $previews;
    }

    public function getGroupPreviewForId(int $userId, int $groupId): ?ConversationPreview
    {
       $previews = ConversationPreview::query()
            ->select([
                'id',
                'user_id',
                'conversation_id',
                'group_id',
                'type',
                'last_read_message_id',
                'unread_count',
                'is_muted',
                'updated_at',
            ])
            ->where('user_id', $userId)
            ->where('group_id', $groupId)
            ->with([
                // 'conversation:id,user_id_1,user_id_2,last_message_id',
                // 'conversation.user1:id,name,avatar',
                // 'conversation.user2:id,name,avatar',
                // 'conversation.lastMessage:id,message,created_at,sender_id',
                'group:id,name,description,avatar,owner_id,last_message_id',
                'group.lastMessage:id,message,created_at,sender_id',
            ])
            ->orderByDesc('updated_at')
            ->first();

        return $previews;
    }
}
