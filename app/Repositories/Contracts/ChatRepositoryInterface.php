<?php

namespace App\Repositories\Contracts;

use App\Models\Message;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Collection;

interface ChatRepositoryInterface
{
    public function getSidebarForUser(int $userId): Collection;

    public function getPrivateMessagesFor(int $conversationId, int $perPage = 50): CursorPaginator;

    public function getGroupMessagesFor(int $groupId, int $perPage = 50): CursorPaginator;

    public function getOlderMessagesBeforId(string $type, int $roomId, ?string $cursorStr = null, int $perPage = 50): CursorPaginator;

    public function saveMessage(int $senderId, ?int $conversationId, ?int $groupId, ?string $text): Message;

    public function deleteMessage(int $senderId, Message $message): ?Message;
}
