<?php

namespace App\Services;

use App\Events\BlockUnblockEvent;
use App\Models\Conversation;
use App\Models\ConversationPreview;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Repositories\Contracts\PrivateConversationRepositoryInterface;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PrivateConversationService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private PrivateConversationRepositoryInterface $privateConversationRepo,
        private MessageRepositoryInterface $messageRepo,
        private SidebarRepositoryInterface $sidebarRepo

    ) {}

    public function createPrivateConversation(int $userOne, int $userTwo): Conversation
    {
        return $this->privateConversationRepo->createPrivateConversation($userOne, $userTwo);
    }

    public function deletePrivateConversation(int $conversationId): bool
    {
        Gate::authorize('isUserPartOfPrivateConversation', $conversationId);

        return $this->privateConversationRepo->deletePrivateConversation($conversationId);
    }


    public function blockUnblockUser(int $blockUserId, int $conversationId): array
    {
        Gate::authorize('isUserPartOfPrivateConversation', $conversationId);

        $status = $this->privateConversationRepo->getBlockStatus(Auth::id(), $blockUserId);

        $isBlocked = $this->privateConversationRepo->isBlockedByMe(
            Auth::id(),
            $blockUserId
        );
        //    $isBlocked
        if ($status['is_blocked_by_me_at'] !== null) {
            $result = $this->privateConversationRepo->unblockUser(
                Auth::id(),
                $blockUserId
            );


            $status['is_blocked_by_me_at'] = null;
            $targetUserstatus = $this->privateConversationRepo->getBlockStatus($blockUserId, Auth::id());
            broadcast(new BlockUnblockEvent($conversationId, $blockUserId, $targetUserstatus))->toOthers();

            return $status;
            
        }

        $result = $this->privateConversationRepo->blockUser(
            Auth::id(),
            $blockUserId
        );

       
        $date = $this->privateConversationRepo->isBlockedByMeAt(Auth::id(), $blockUserId);
        $status['is_blocked_by_me_at'] = $date ? Carbon::parse($date)->utc()->toISOString() : null;

        $targetUserstatus = $this->privateConversationRepo->getBlockStatus($blockUserId, Auth::id());
        broadcast(new BlockUnblockEvent($conversationId, $blockUserId, $targetUserstatus))->toOthers();

        return $status;
        
    }

    public function isBlockedByMe(int $userId, int $targetUserId): bool
    {
        return $this->privateConversationRepo->isBlockedByMe($userId, $targetUserId);
    }


    public function getPrivateConversationByUsersIds(int $userId): ?Conversation
    {
        return $this->privateConversationRepo->findBetweenUsers(Auth::id(), $userId);
    }

    public function getPrivateConversationPreviewForId(int $conversationId): ?ConversationPreview
    {
        $authId = Auth::id();
        $preview = $this->sidebarRepo->getPrivateConversationPreviewForId($authId, $conversationId);

        if (! $preview) {
            return null;
        }

        $targetUser = $preview->conversation->user1->id === $authId
        ? $preview->conversation->user2
        : $preview->conversation->user1;

        $blockStatus = $this->privateConversationRepo->getBlockStatus($authId, $targetUser->id);

        $preview->setAttribute(
            'is_blocked_by_me_at',
            $blockStatus['is_blocked_by_me_at']
        );

        $preview->setAttribute(
            'am_i_blocked_at',
            $blockStatus['am_i_blocked_at']
        );

        return $preview;
    }
}
