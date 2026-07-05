<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageDeleted implements ShouldBroadcast, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets;

    public $queue = 'broadcasts';

    /**
     * Create a new event instance.
     */
    public function __construct(public array $message)
    {
        \Log::info('MessageDeleted constructor', [
            'type' => gettype($this->message),
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {

        // \Log::info('MessageDeleted channel', [
        //     'conversation_id' => $this->message->conversation_id,
        //     'group_id' => $this->message->group_id,
        // ]);

        if (isset($this->message['conversation_id'])) {
            return [
                new PrivateChannel('private.chat.'.$this->message['conversation_id']),
            ];
        }

        if (isset($this->message['group_id'])) {

            return [
                new PrivateChannel('group.chat.'.$this->message['group_id']),
            ];
        }

        return [];
    }

    public function broadcastAs(): string
    {
        return 'message.deleted';
    }

    public function broadcastWith(): array
    {
        \Log::info('MessageDeleted broadcastWith');

        return [
            'message' => 'Message deleted successfully.',
            'data' => $this->message ?? [],
        ];
    }
}
