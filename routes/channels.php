<?php

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Gate;

Broadcast::channel('online', function (User $user) {
    return $user ? new UserResource($user) : null;
    //  return $user ? (new UserResource($user))->resolve() : null;
});


Broadcast::channel('user.{userId}', function (User $user, int $userId) {

    return $user->id === $userId;
});

Broadcast::channel('private.chat.{conversationId}', function (User $user, int $conversationId) {
    return Gate::forUser($user)
        ->allows('isUserPartOfPrivateConversation', $conversationId);
});

Broadcast::channel('group.chat.{groupId}', function (User $user, int $groupId) {
    return Gate::forUser($user)
        ->allows('isGroupMember', $groupId);
});
// Broadcast::channel('group.deleted.{groupId}', function (User $user, int $groupId) {
//     return $user->groups->contains('id', $groupId);
// });
