<?php

namespace App\Repositories\Contracts;

use App\Models\MessageAttachment;

interface MessageAttachmentRepositoryInterface
{
    public function createAttachment(array $data): MessageAttachment;

    public function createAttachments(array $attachments): bool;

    public function deleteAttachments(int $messageId): bool;

    public function deleteAllAttachmentForGroup(int $groupId): int;

    public function getAllAttachmentPathsForGroup(int $groupId): array;

    public function getAllAttachmentPathsForMessage(int $messageId): array;
}
