<?php

namespace App\Events;

use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class MessageCreated implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queue = 'broadcasts';

    /**
     * Create a new event instance.
     */
    public function __construct(public Message $message)
    {
        Log::info('2 Constructor', [
            'time' => microtime(true),
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        if ($this->message->conversation_id) {
            return [
                new PrivateChannel('private.chat.'.$this->message->conversation_id),
            ];
        }

        if ($this->message->group_id) {

            return [
                new PrivateChannel('group.chat.'.$this->message->group_id),
            ];
        }

        return [];
    }

    public function broadcastAs(): string
    {
        return 'message.created';
    }

    public function broadcastWith(): array
    {
        Log::info('3 broadcastWith', [
            'time' => microtime(true),
        ]);

        return [
            'message' => 'Message sent successfully.',
            'data' => new MessageResource($this->message) ?? [],
        ];
    }
}
