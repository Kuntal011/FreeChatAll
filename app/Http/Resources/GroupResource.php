<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupResource extends JsonResource
{
    public static $wrap = null;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $preview = new ConversationPreviewResource($this);

        return [
            ...$preview->resolve(),
            'description' => $this->group->description,
            // 'owner' => new UserResource($this->owner),
            'owner_id' => $this->group->owner_id,
            'group_context' => [
                'group_id'=>$this->group->id,
                'can_send_messages' => $this->can_send_messages,
                'role' => $this->role,
            ],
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
