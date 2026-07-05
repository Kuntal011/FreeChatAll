<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = ['user_id_1', 'user_id_2', 'last_message_id'];

    public function user1()
    {
        // return $this->belongsTo(User::class, 'user_id_1');
        return $this->belongsTo(User::class, 'user_id_1')
            ->select('id', 'name', 'avatar');
    }

    public function user2()
    {
        // return $this->belongsTo(User::class, 'user_id_2');
        return $this->belongsTo(User::class,'user_id_2')
            ->select('id','name','avatar');
    }

    public function lastMessage()
    {
        return $this->belongsTo(Message::class, 'last_message_id')
            ->select(['id', 'conversation_id', 'message', 'created_at']);
    }

    public function getOtherUserIdForPrivateChat(int $userId): int
    {
        return $this->user_id_1 === $userId
            ? $this->user_id_2
            : $this->user_id_1;
    }

    public function getOtherUser()
    {
        return $this->user_id_1 === Auth::id() ? $this->user2 : $this->user1;
    }

    public function getIsBlockedByMeAttribute()
    {
        $otherUser = $this->getOtherUser();
        if (! $otherUser) {
            return null;
        }

        $blockedRecord = Auth::user()->blockedUsers->firstWhere('id', $otherUser->id);

        return $blockedRecord ? $blockedRecord->pivot->created_at : null;
    }

    /**
     * Check if the other user has blocked the authenticated user.
     */
    public function getAmIBlockedAttribute()
    {
        $otherUser = $this->getOtherUser();
        if (! $otherUser) {
            return null;
        }

        $blockedByRecord = Auth::user()->blockedByUsers->firstWhere('id', $otherUser->id);

        return $blockedByRecord ? $blockedByRecord->pivot->created_at : null;
    }

    public static function findConversation(int $user1, int $user2): ?Conversation
    {
        return static::query()
            ->where(function ($q) use ($user1, $user2) {
                $q->where('user_id_1', $user1)->where('user_id_2', $user2);
            })
            ->orWhere(function ($q) use ($user1, $user2) {
                $q->where('user_id_1', $user2)->where('user_id_2', $user1);
            })
            ->first();
    }

    public static function currentFallbackPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'conversation_id'=>null,
            'name' => $user->name,
            'type' => 'user',
            'avatar_url' => $user->avatar ? asset(Storage::url($user->avatar)) : null,
            'last_message' => null,
            'last_message_date' => null,
            'unread_count' => 0,
            'last_read_message_id'=>null,
            // 'last_read_message_id'=>'this is a check ok',
            'is_muted'=>false,

            'peer_context' => [
                'is_blocked_by_me_at' => null,
                'has_blocked_me_at' => null,
            ],
            // 'group_context' => null,
        ];
    }

    // public static function getConversationForSidebar(User $authUser)
    // {
    //     $users = User::getUsersExceptAuthUser($authUser);
    //     $groups = Group::getGroupsForAuthUser($authUser);

    //     // blocked user info fetch
    //     $blockedByMe = $authUser
    //         ->blockedUsers()
    //         ->pluck('blocked_user.blocked_at', 'users.id')
    //         ->all();

    //     $blockedMe = $authUser
    //         ->blockedByUsers()
    //         ->pluck('blocked_user.blocked_at', 'users.id')
    //         ->all();

    //     // creating a Conversations object for frontend
    //     $users->each(function (User $user) use ($blockedByMe, $blockedMe) {
    //         $user->setAttribute(
    //             'is_blocked_by_me',
    //             $blockedByMe[$user->id] ?? null
    //         );

    //         $user->setAttribute(
    //             'has_blocked_me',
    //             $blockedMe[$user->id] ?? null
    //         );
    //     });

    //     return collect()->concat($users)->concat($groups);

    // }

    public static function updateConversationWithMessage(
        int $receiverId,
        Message $message
    ) {
        $conversation = Conversation::findConversation(
            $receiverId,
            Auth::id()
        );

        if ($conversation) {

            $conversation->update([
                'last_message_id' => $message->id,
            ]);

        } else {

            Conversation::create([
                'user_id_1' => min($receiverId, Auth::id()),
                'user_id_2' => max($receiverId, Auth::id()),
                'last_message_id' => $message->id,
            ]);
        }
    }
}
