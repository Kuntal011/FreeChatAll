<?php

namespace App\Jobs;

use App\Events\GroupDeletingEvent;
use App\Models\Group;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;


class DeleteGroupJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $groupId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
       GroupDeletingEvent::dispatch($this->groupId);
    }
}
