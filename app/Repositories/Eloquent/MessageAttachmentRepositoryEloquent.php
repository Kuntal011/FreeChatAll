<?php

namespace App\Repositories\Eloquent;

use App\Models\MessageAttachment;
use App\Repositories\Contracts\MessageAttachmentRepositoryInterface;

class MessageAttachmentRepositoryEloquent implements MessageAttachmentRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createAttachment(array $data): MessageAttachment
    {
        return MessageAttachment::create($data);
    }

    public function createAttachments(array $attachments): bool
    {
        return MessageAttachment::query()->insert($attachments);
    }

    public function deleteAttachments(int $messageId): bool
    {
        return MessageAttachment::query()->where(
            'message_id',
            $messageId
        )->delete() > 0;
    }

    public function deleteAllAttachmentForGroup(int $groupId): int
    {
        return MessageAttachment::query()
            ->whereHas('message', function ($query) use ($groupId) {
                $query->where('group_id', $groupId);
            })
            ->delete();
    }

    public function getAllAttachmentPathsForGroup(int $groupId): array
    {
        return MessageAttachment::query()
            ->whereHas('message', function ($query) use ($groupId) {
                $query->where('group_id', $groupId);
            })
            ->pluck('path')
            ->toArray();
    }

    public function getAllAttachmentPathsForMessage(int $messageId): array
    {
        return MessageAttachment::query()
            ->where('message_id', $messageId)
            ->pluck('path')
            ->toArray();
    }
}
