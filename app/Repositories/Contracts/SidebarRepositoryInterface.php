<?php

namespace App\Repositories\Contracts;

use App\Models\ConversationPreview;
use Illuminate\Support\Collection;

interface SidebarRepositoryInterface
{
    public function getSidebarForUser(int $userId): Collection;

    public function createConversationPreview(
        array $data
    ): ConversationPreview;

    public function deletePrivatePreview(
        int $ownerId,
        int $conversationId
    ): bool;

    public function deleteGroupPreview(
        int $ownerId,
        int $groupId
    ): bool;

    public function deleteAllPreviewForGroup(
        int $groupId
    ): bool;

    public function blockUser(
        int $ownerId,
        int $conversationId
    ): bool;

    public function unblockUser(
        int $ownerId,
        int $conversationId
    ): bool;

    public function changeGroupRole(
        int $ownerId,
        int $groupId
    ): bool;

    public function getPrivateConversationPreviewForId(int $userId, int $conversationId): ?ConversationPreview;

    public function getGroupPreviewForId(int $userId, int $groupId): ?ConversationPreview;
}
