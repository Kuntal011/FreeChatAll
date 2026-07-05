<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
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
            // 'conversation_id' => $this->conversation_id,
            'peer_context' => [
                'is_blocked_by_me_at' => $this->is_blocked_by_me_at
                    ? $this->formatDate($this->is_blocked_by_me_at)
                    : null,
                'am_i_blocked_at' => $this->am_i_blocked_at
                    ? $this->formatDate($this->am_i_blocked_at)
                    : null,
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
