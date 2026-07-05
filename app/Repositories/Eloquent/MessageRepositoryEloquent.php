<?php

namespace App\Repositories\Eloquent;

use App\Models\Message;
use App\Repositories\Contracts\MessageRepositoryInterface;
use Illuminate\Pagination\CursorPaginator;

class MessageRepositoryEloquent implements MessageRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    private function paginateMessages(string $columnName, int $id, int $perPage, ?string $cursorStr): CursorPaginator
    {

        if ($columnName === 'group_id') {
            return Message::query()
                ->select(['id', 'message', 'sender_id', 'group_id', 'created_at'])
                ->with([
                    // 'group:id',
                    'messageAttachments',
                    'sender:id,name,avatar',
                ])
                // ->with(['messageAttachments', 'sender'])
                ->where($columnName, $id)
                ->latest('id')
                ->cursorPaginate(
                    $perPage,
                    ['*'],
                    'cursor',
                    $cursorStr
                );
        }

        return Message::query()
            ->select(['id', 'message', 'sender_id', 'conversation_id', 'created_at'])
            ->with([
                // 'conversation:id,user_id_1,user_id_2',
                'messageAttachments',
                'sender:id,name,avatar',
            ])
            ->where($columnName, $id)
            ->latest('id')
            ->cursorPaginate(
                $perPage,
                ['*'],
                'cursor',
                $cursorStr
            );
    }

    public function createMessage(array $data): Message
    {
        return Message::create($data);
    }

    public function findMessage(int $id): Message
    {
        return Message::findOrFail($id);
    }

    public function deleteMessage(int $messageId): bool
    {
        return Message::destroy($messageId) > 0;
    }

    public function getPrivateMessages(int $conversationId, int $perPage = 50, ?string $cursorStr = null): CursorPaginator
    {

        return $this->paginateMessages(
            'conversation_id',
            $conversationId,
            $perPage,
            $cursorStr
        );

    }

    public function getGroupMessages(int $groupId, int $perPage = 50, ?string $cursorStr = null): CursorPaginator
    {

        return $this->paginateMessages(
            'group_id',
            $groupId,
            $perPage,
            $cursorStr
        );
    }

    public function getPreviousGroupMessage(int $groupId, int $excludedMessageId): ?Message
    {
        return Message::query()
            ->where('group_id', $groupId)
            ->where('id', '!=', $excludedMessageId)
            ->latest('id')
            ->first();
    }

    public function getPreviousConversationMessage(int $conversationId, int $excludedMessageId): ?Message
    {
        return Message::query()
            ->where('conversation_id', $conversationId)
            ->where('id', '!=', $excludedMessageId)
            ->latest('id')
            ->first();
    }

    public function deletePrivateMessages(int $conversationId): bool
    {
        return Message::query()
            ->where('conversation_id', $conversationId)
            ->delete() > 0;
    }

    public function deleteGroupMessages(int $groupId): bool
    {
        return Message::query()
            ->where('group_id', $groupId)
            ->delete() > 0;
    }
}
