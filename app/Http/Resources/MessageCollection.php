<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class MessageCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => MessageResource::collection($this->collection),
            'next_cursor' => optional($this->nextCursor())->encode(),
            'previous_cursor' => optional($this->previousCursor())->encode(),
            'has_more' => $this->hasMorePages(),
        ];
    }
}
