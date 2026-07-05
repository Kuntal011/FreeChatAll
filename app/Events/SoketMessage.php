<?php

namespace App\Events;

use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SoketMessage implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public Message $message) {}

    public function broadcastWith(): array
    {

        return [
            'message' => new MessageResource($this->message),
        ];

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */

    // public function broadcastAs()
    // {
    //     return 'SoketMessage';
    // }

    // public function broadcastOn(): array
    // {
    //     $m = $this->message;
    //     $channels = [];
    //     $receiver = Conversation::query()->where('id', $m->conversation_id)->getOtherUser();

    //     if ($m->group_id) {
    //         $channels[] = new PrivateChannel('message.group.'.$m->group_id);
    //     } else {
    //         $channels[] = new PrivateChannel('message.user.'.collect([$m->sender_id, $receiver])->sort()
    //             ->implode('-'));
    //     }

    //     return $channels;
    // }
    public function broadcastOn(): array
    {
        $m = $this->message;
        $channels = [];

        if ($m->group_id) {
            $channels[] = new PrivateChannel('message.group.'.$m->group_id);
        } else {
            // 1. Fetch the exact Conversation model instance
            $conversation = Conversation::find($m->conversation_id);

            if ($conversation) {
                // 2. Safely call your strongly-typed helper method
                $receiverId = $conversation->getOtherUserIdForPrivateChat($m->sender_id);

                // 3. Sort and join the integer IDs to form the exact channel name
                $channelSlug = collect([$m->sender_id, $receiverId])->sort()->implode('-');

                $channels[] = new PrivateChannel('message.user.'.$channelSlug);
            }
        }

        return $channels;
    }
}
