<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class DeleteAttachmentFilesJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public array $paths
    ) {}

    public function handle(): void
    {
        foreach ($this->paths as $path) {
            Storage::disk('public')->delete($path);
        }
    }
}