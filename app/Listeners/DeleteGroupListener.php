<?php

namespace App\Listeners;

use App\Events\GroupDeletingEvent;
use App\Jobs\DeleteAttachmentFilesJob;
use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Contracts\MessageAttachmentRepositoryInterface;
use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Repositories\Contracts\SidebarRepositoryInterface;
use Illuminate\Support\Facades\DB;

class DeleteGroupListener
{
    /**
     * Create the event listener.
     */
    public function __construct(
        private GroupRepositoryInterface $groupRepo,
        private SidebarRepositoryInterface $sidebarRepo,
        private MessageRepositoryInterface $messageRepo,
        private MessageAttachmentRepositoryInterface $attachmentRepo
    ) {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(GroupDeletingEvent $event): void
    {

        $paths = $this->attachmentRepo->getAllAttachmentPathsForGroup($event->groupId);
        if (! empty($paths)) {
            DeleteAttachmentFilesJob::dispatch($paths)->delay(now()->addSeconds(5));
        }
        DB::transaction(function () use ($event) {
            $this->attachmentRepo->deleteAllAttachmentForGroup($event->groupId);
            $this->sidebarRepo->deleteAllPreviewForGroup($event->groupId);
            $this->messageRepo->deleteGroupMessages($event->groupId);
            $this->groupRepo->removeAllMembers($event->groupId);
            $this->groupRepo->deleteGroup($event->groupId);

        });
    }
}
