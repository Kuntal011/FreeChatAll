<?php

namespace App\Repositories\Eloquent;

use App\Models\Conversation;
use App\Models\ConversationPreview;
use App\Models\Group;
use App\Models\Message;
use App\Repositories\Contracts\ChatRepositoryInterface;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class EloquentChatRepository implements ChatRepositoryInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getSidebarForUser(int $userId): Collection
    {

        //  get all row private and group
        $previews = ConversationPreview::query()
            ->where('user_id', $userId)
            ->with(['conversation',
                'conversationLastMessage',
                'group',
                'groupLastMessage',
            ])
            ->orderBy('updated_at', 'desc')
            ->get();

        return $previews;
    }

    public function getPrivateMessagesFor(int $conversationId, int $perPage = 50): CursorPaginator
    {

        $authId = Auth::id();
        // check auth user is a part of conversation .
        $conversation = Conversation::select(['id', 'user_id_1', 'user_id_2'])
            ->where(fn ($q) => $q->where('user_id_1', $authId)->orWhere('user_id_2', $authId))
            ->findOrFail($conversationId);

        $paginator = Message::query()
            ->with(['messageAttachments', 'sender'])
            ->where('conversation_id', $conversation->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage);

        $paginator->nextPageUrl();
        $paginator->previousPageUrl();

        return $paginator;

    }

    public function getGroupMessagesFor(int $groupId, int $perPage = 50): CursorPaginator
    {

        $group = Group::findOrFail($groupId);
        $groupIds = $group->members()->pluck('users.id')->toArray();

        // check user is part of the group  or not
        if (! in_array(Auth::id(), $groupIds)) {
            abort(403);
        }

        $paginator = Message::query()
            ->with(['messageAttachments', 'sender'])
            ->where('group_id', $groupId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->cursorPaginate($perPage);

        $paginator->nextPageUrl();
        $paginator->previousPageUrl();

        return $paginator;

    }

    // get older message
    public function getOlderMessagesBeforId(string $type, int $roomId, ?string $cursorStr = null, int $perPage = 50): CursorPaginator
    {

        
        $targetRoom = null;
        $authId = Auth::id();

        $query = Message::query()
            ->with(['messageAttachments', 'sender'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($type === 'user') {
            // check user part of conversation and find conversation
            $targetRoom = Conversation::select(['id', 'user_id_1', 'user_id_2'])
                ->where(function ($q) use ($authId, $roomId) {
                    $q->where('user_id_1', $authId)->where('user_id_2', $roomId);
                })
                ->orWhere(function ($q) use ($authId, $roomId) {
                    $q->where('user_id_1', $roomId)->where('user_id_2', $authId);
                })
                ->firstOrFail();

            $query->where('conversation_id', $targetRoom->id);
        }

        if ($type === 'group') {

            $targetRoom = Group::findOrFail($roomId);
            $groupIds = $targetRoom->members()->pluck('users.id')->toArray();
            // check user is part of the group  or not
            if (! in_array(Auth::id(), $groupIds)) {
                abort(403);
            }
            $query->where('group_id', $roomId);
        }

        $paginator = $query->cursorPaginate($perPage, ['*'], 'cursor', $cursorStr);

        $paginator->nextPageUrl();
        $paginator->previousPageUrl();

        return $paginator;

    }

    public function saveMessage(int $senderId, ?int $conversationId, ?int $groupId, ?string $text): Message
    {
        return new Message;
    }

    public function deleteMessage(int $senderId, Message $message): ?Message
    {
        // Safety check: Ensure the person trying to delete it actually owns it!
        // if ($message->sender_id !== $senderId) {
        //     return null;
        // }

        // $group = null;
        // $conversation = null;
        // $lastMessage = null;

        // if ($message->group_id) {
        //     $group = Group::where('last_message_id', $message->id)->first();
        // } else {
        //     $conversation = Conversation::where('last_message_id', $message->id)->first();
        // }

        // $message->delete();

        // if ($group) {
        //     $group = Group::find($group->id);
        //     $lastMessage = $group?->lastMessage;
        // } elseif ($conversation) {
        //     $conversation = Conversation::find($conversation->id);
        //     $lastMessage = $conversation?->lastMessage;
        // }

        // return response()->json([
        //     'message' => $lastMessage ? new MessageResource($lastMessage) : null,
        // ]);

        // return (bool) $message->delete();

        return Message;
    }
}
