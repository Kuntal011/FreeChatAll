<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public static $wrap = false;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        // $roomId = null;
        $type = null;

        if ($this->conversation_id) {
            $type = 'user';

        } elseif ($this->group_id) {
            $type = 'group';
        }

        return [
            'id' => $this->id,
            'message' => $this->message,
            'conversation_id' => $this->when(
                $this->conversation_id,
                $this->conversation_id
            ),
            'group_id' => $this->when(
                $this->group_id,
                $this->group_id
            ),

            'sender' => [
                'id' => $this->sender->id,
                'name' => $this->sender->name,
                'avatar' => $this->sender->avatar,
            ],
            'room_type' => $type,
            'attachments' => MessageAttachmentResource::collection($this->whenLoaded('messageAttachments')),
            // Standardized, air-tight temporal timestamps
            'created_at' => $this->created_at ? $this->formatDate($this->created_at) : null,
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
