<?php

namespace App\Repositories\Contracts;

use App\Models\Message;
use Illuminate\Pagination\CursorPaginator;

interface MessageRepositoryInterface
{
    public function createMessage(array $data): Message;

    public function findMessage(int $id): Message;

    public function deleteMessage(int $messageId): bool;

    public function getPrivateMessages(
        int $conversationId,
        int $perPage = 50,
        ?string $cursorStr = null
    ): CursorPaginator;

    public function deletePrivateMessages(
        int $conversationId,
    ): bool;

    public function deleteGroupMessages(
        int $groupId,
    ): bool;

    public function getGroupMessages(
        int $groupId,
        int $perPage = 50,
        ?string $cursorStr = null
    ): CursorPaginator;

    public function getPreviousGroupMessage(
        int $groupId,
        int $excludedMessageId
    ): ?Message;

    public function getPreviousConversationMessage(
        int $conversationId,
        int $excludedMessageId
    ): ?Message;
}
