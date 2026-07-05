<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ConversationPreviewResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $targetId = null;
        $lastMessage = null;
        $lastMessageDate = null;
        $name = null;
        $avatar = null;
        $type = null;

        if ($this->type === 'group') {
            $targetId = $this->group_id;
            $name = $this->group->name;
            $avatar = $this->group->avatar;
            $type = $this->type;
            $lastMessage = $this->group->lastMessage?->message;
            $lastMessageDate = $this->group->lastMessage?->created_at;
        }
        if ($this->type === 'user') {

            $targetUser = $this->conversation->user1->id === $this->user_id
                ? $this->conversation->user2
                : $this->conversation->user1;

            $targetId = $targetUser->id;
            $name = $targetUser->name;
            $avatar = $targetUser->avatar;
            $type = $this->type;
            $lastMessage = $this->conversation->lastMessage?->message;
            $lastMessageDate = $this->conversation->lastMessage?->created_at;
        }

        return [
            'id' => $targetId,
            'conversation_id' => $this->when(
                $this->type === 'user',
                $this->conversation_id
            ),
            'name' => $name,
            'type' => $type,
            'avatar_url' => $avatar
                ? asset(Storage::url($avatar))
                : null,
            'last_message' => $lastMessage ?? null,
            'last_message_date' => $lastMessageDate ? $this->formatDate($lastMessageDate) : null,
            'last_read_message_id' => $this->last_read_message_id,
            'unread_count' => $this->unread_count,
            'is_muted' => (bool) $this->is_muted,

        ];

    }

    /**
     * @param  mixed  $date
     */
    protected function formatDate($date): ?string
    {
        if (! $date) {
            return null;
        }

        if ($date instanceof CarbonInterface) {
            return $date->utc()->toISOString();
        }

        return Carbon::parse($date)->utc()->toISOString();
    }
}
