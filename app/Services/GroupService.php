<?php

namespace App\Services;

use App\Jobs\DeleteGroupJob;
use App\Models\ConversationPreview;
use App\Models\Group;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\MessageAttachmentRepositoryInterface;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class GroupService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private GroupRepositoryInterface $groupRepo,
        private MessageAttachmentRepositoryInterface $attachmentRepo,
        private SidebarRepositoryInterface $sidebarRepo
    ) {}

    // public function createGroup(array $data): Group
    // {
    //     return $this->groupRepo->createGroup($data);
    // }
    public function createGroup(array $data): Group
    {
        return DB::transaction(function () use ($data) {

            $data['owner_id'] = Auth::id();
            $group = $this->groupRepo->createGroup($data);

            $members = collect($data['user_ids'] ?? [])
                ->map(fn ($id) => [
                    'user_id' => $id,
                    'group_id' => $group->id,
                    'role' => 'member',
                    'can_send_messages' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
                ->toArray();

            // add owner as admin
            $members[] = [
                'user_id' => Auth::id(),
                'group_id' => $group->id,
                'role' => 'admin',
                'can_send_messages' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (! empty($members)) {
                $this->groupRepo->addMemberList($members);
            }

            return $group;
        });
    }

    public function addMember(int $groupId, int $userId): bool
    {

        Gate::authorize('isGroupAdmin', $groupId);

        return $this->groupRepo->addMember($groupId, $userId);
    }

    public function removeMember(int $groupId, int $userId): bool
    {
        Gate::authorize('isGroupAdmin', $groupId);
        Gate::authorize('isNotOwner', [$userId, $groupId]);

        return $this->groupRepo->removeMember($groupId, $userId);
    }

    public function getAllMembers(Group $group): Collection
    {
        return $this->groupRepo->getAllMembers($group);
    }

    // public function leaveGroup(int $groupId, int $userId): bool
    // {

    // }

    public function deleteGroup(int $groupId): void
    {
        Gate::authorize('isGroupOwner', $groupId);
        DeleteGroupJob::dispatch($groupId);
    }

    // public function promoteToAdmin(int $groupId, int $userId): bool
    // {

    // }

    // public function demoteAdmin(int $groupId, int $userId): bool
    // {

    // }

    public function updateGroup(array $data, int $groupId): bool
    {
        Gate::authorize('isGroupAdmin', $groupId);

        // return $this->groupRepo->updateGroup($data, $groupId);
        return DB::transaction(function () use ($data, $groupId) {

            // $data['owner_id'] = Auth::id();
            $oldMemberIds = $this->groupRepo->getMemberIds($groupId);
            $newMembersIds = $data['user_ids'] ?? [];
            unset($data['user_ids']);

            $toAdd = array_diff($newMembersIds, $oldMemberIds);
            $toRemove = array_diff($oldMemberIds, $newMembersIds);
            $ownerId = $this->groupRepo->getOwnerId($groupId);
            $toRemove = array_diff($toRemove, [$ownerId]);

            if (! empty($toAdd)) {

                $members = collect($toAdd)
                    ->map(fn ($id) => [
                        'user_id' => $id,
                        'group_id' => $groupId,
                        'role' => 'member',
                        'can_send_messages' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                    ->toArray();

                $this->groupRepo->addMemberList($members);
            }

            if (! empty($toRemove)) {
                $this->groupRepo->removeMemberList(
                    $groupId,
                    $toRemove
                );
            }

            return $this->groupRepo->updateGroup($data, $groupId);
        });
    }

    public function getGroupPreviewForId(int $groupId): ?ConversationPreview
    {
        $authId = Auth::id();
        $preview = $this->sidebarRepo->getGroupPreviewForId(Auth::id(), $groupId);

        if (! $preview) {
            return null;
        }

        $memberGroupContext = $this->groupRepo->getMemberContext($groupId, $authId);

        $preview->setAttribute(
            'role',
            $memberGroupContext->role
        );

        $preview->setAttribute(
            'can_send_messages',
            $memberGroupContext->can_send_messages
        );

        return $preview;

    }

    // public 
}
