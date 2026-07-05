<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class GroupPolicy
{

    /**
     * Determine whether the user can update and delete the model.
     */
    public function isGroupMember(User $user, int $groupId): bool
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->exists();
    }

    public function isGroupAdmin(User $user, int $groupId): bool
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->where('role', 'admin')
            ->exists() || $this->isGroupOwner($user, $groupId);
    }

    public function isGroupOwner(User $user, int $groupId): bool
    {
        return Group::query()
            ->where('id', $groupId)
            ->where('owner_id', $user->id)
            ->exists();
    }

    public function canSendMessage(User $user, int $groupId)
    {
        return DB::table('group_user')
            ->where('group_id', $groupId)
            ->where('user_id', $user->id)
            ->where('can_send_messages', true)
            ->exists();
    }
    public function isNotOwner(User $user, int $userId , int $groupId)
    {
        return ! Group::query()
            ->where('id', $groupId)
            ->where('owner_id', $userId)
            ->exists();
    }

}
