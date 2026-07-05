<?php

namespace App\Events;

use App\Repositories\Contracts\GroupRepositoryInterface;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SidebarUpdateOnGroupMessageCreate implements ShouldBroadcast , ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $queue = 'broadcasts';

    /**
     * Create a new event instance.
     */
    public function __construct(public array $groupPreview)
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

        $members = app(GroupRepositoryInterface::class)
            ->getMemberIds($this->groupPreview['id']);

        return collect($members)
            ->map(fn ($id) => new PrivateChannel('user.'.$id))
            ->all();

        // return [
        //         new PrivateChannel('channel-name'),
        //     ];
    }

    public function broadcastAs(): string
    {
        return 'sidebar.update.on.group.message.create';
    }

    public function broadcastWith(): array
    {

        return [
            'data' => $this->groupPreview ?? [],
        ];
    }
}
