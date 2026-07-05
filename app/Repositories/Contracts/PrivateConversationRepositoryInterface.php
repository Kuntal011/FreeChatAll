<?php

namespace App\Repositories\Contracts;

use App\Models\Conversation;

interface PrivateConversationRepositoryInterface
{
    public function findPrivateConversation(int $id): Conversation;

    public function findBetweenUsers(
        int $userOne,
        int $userTwo
    ): ?Conversation;

    public function createPrivateConversation(int $userOne, int $userTwo): Conversation;

    public function deletePrivateConversation(int $conversationId): bool;

    public function updateLastMessage(
        int $conversationId,
        int $messageId
    ): bool;

    public function isLastMessage(int $conversationId, int $messageId): bool;

    public function blockUser(int $userId, int $blockedUserId): bool;

    public function unblockUser(int $userId, int $blockedUserId): bool;

    public function isBlockedByMeAt(int $userId, int $targetUserId): ?string;

    public function amIBlockedAt(int $userId, int $targetUserId): ?string;

    public function getBlockStatus(
        int $userId,
        int $targetUserId
    ): array;

    public function getOtherUserId(int $userOneId, int $conversationId) : int ;
    public function isBlockedByMe(int $userId, int $targetUserId): bool;
}
