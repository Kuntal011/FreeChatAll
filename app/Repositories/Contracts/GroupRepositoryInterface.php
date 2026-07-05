<?php

namespace App\Repositories\Contracts;

use App\Models\Group;
use Illuminate\Support\Collection;

interface GroupRepositoryInterface
{
    public function createGroup(array $data): Group;

    public function deleteGroup(int $groupId): bool;

    public function findGroup(int $id): Group;

    public function getMemberIds(
        int $groupId
    ): array;

    public function addMember(
        int $groupId,
        int $userId
    ): bool;

    public function removeMember(
        int $groupId,
        int $userId
    ): bool;
    public function addMemberList(
        array $data
    ): bool;

   public function removeMemberList(int $groupId, array $userIds): bool;

    public function updateLastMessage(
        int $groupId,
        int $messageId
    ): bool;

    public function isLastMessage(int $groupId, int $messageId): bool;

    public function updateGroup(array $data, int $groupId): bool;

    // public function isAdmin(int $groupId, int $userId): bool;
    public function getOwnerId(int $groupId) : int ;
    public function removeAllMembers(int $groupId) : bool ;
    public function getAllMembers(Group $group) : Collection;
    public function getMemberContext(int $groupId, int $userId): ?object;
}
