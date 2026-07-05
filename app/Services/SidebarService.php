<?php

namespace App\Services;

use App\Models\ConversationPreview;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class SidebarService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private SidebarRepositoryInterface $sidebarRepo
    ) {}

    public function getSidebarForUser(int $userId): Collection
    {
        return $this->sidebarRepo->getSidebarForUser($userId);
    }

    public function getPrivateConversationPreviewForId(int $conversationId): ?ConversationPreview
    {
        return $this->sidebarRepo->getPrivateConversationPreviewForId(Auth::id(), $conversationId);
    }

    public function getGroupPreviewForId(int $groupId): ?ConversationPreview
    {
        return $this->sidebarRepo->getGroupPreviewForId(Auth::id(), $groupId);
    }

    public function getPrivateConversationPreviewForUserId(int $userId, int $conversationId): ?ConversationPreview
    {
        return $this->sidebarRepo->getPrivateConversationPreviewForId($userId, $conversationId);
    }
}
