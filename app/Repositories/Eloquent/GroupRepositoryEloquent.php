<?php

namespace App\Repositories\Eloquent;

use App\Models\Group;
use App\Repositories\Contracts\GroupRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GroupRepositoryEloquent implements GroupRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function createGroup(array $data): Group
    {
        return Group::create($data);
    }

    public function deleteGroup(int $groupId): bool
    {
        return Group::destroy($groupId) > 0;
    }

    public function findGroup(int $id): Group
    {
        return Group::findOrFail($id);
    }

    public function getMemberIds(int $groupId): array
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->pluck('user_id')
            ->toArray();
    }

    public function addMember(int $groupId, int $userId): bool
    {
        // $group = Group::findOrFail($groupId);
        // $result  = $group->members()->syncWithoutDetaching([$userId]);
        // return count($result['attached']) > 0;
        return DB::table('group_user')
            ->insertOrIgnore([
                'group_id' => $groupId,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]) > 0;
    }

    public function removeMember(int $groupId, int $userId): bool
    {
        // $group = Group::findOrFail($groupId);
        // return $group->members()->detach($userId) > 0;
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $userId)
            ->delete() > 0;
    }

    public function addMemberList(array $data): bool
    {
        // $group = Group::findOrFail($groupId);
        // $result  = $group->members()->syncWithoutDetaching([$userId]);
        // return count($result['attached']) > 0;
        return DB::table('group_user')
            ->insertOrIgnore($data) > 0;
    }

    public function removeMemberList(int $groupId, array $userIds): bool
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->whereIn('user_id', $userIds)
            ->delete() > 0;
    }

    public function updateLastMessage(int $groupId, int $messageId): bool
    {
        return Group::query()
            ->where('id', $groupId)
            ->update(['last_message_id' => $messageId]) > 0;
    }

    public function isLastMessage(int $groupId, int $messageId): bool
    {
        // $group = Group::findOrFail($groupId);
        // return $group->last_message_id === $messageId;
        return Group::query()
            ->where('id', $groupId)
            ->where('last_message_id', $messageId)
            ->exists();
    }

    public function updateGroup(array $data, int $groupId): bool
    {
        return Group::query()
            ->where('id', $groupId)
            ->update($data) > 0;
    }

    public function getMemberContext(int $groupId, int $userId): ?object
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $userId)
            ->select('role', 'can_send_messages')
            ->first();
    }

    public function getOwnerId(int $groupId): int
    {
        return Group::query()
            ->where('id', $groupId)
            ->value('owner_id');
    }

    public function removeAllMembers(int $groupId): bool
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->delete() > 0;
    }

    public function getAllMembers(Group $group): Collection
    {
        return $group->members()
            ->select('users.id', 'users.name', 'users.avatar')
            ->get();
    }
}
