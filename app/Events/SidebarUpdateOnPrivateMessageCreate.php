<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SidebarUpdateOnPrivateMessageCreate implements ShouldBroadcast ,ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queue = 'broadcasts';

    /**
     * Create a new event instance.
     */
    public function __construct(public int $receiverId, public array $receiverPreview)
    {
        //
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {

        return [
            new PrivateChannel('user.'.$this->receiverId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'sidebar.update.on.private.message.create';
    }

    public function broadcastWith(): array
    {

        return [
            'data' => $this->receiverPreview ?? [],
        ];
    }
}
