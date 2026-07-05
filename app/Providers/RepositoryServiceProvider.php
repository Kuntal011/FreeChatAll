<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\Contracts\MessageRepositoryInterface;
use App\Repositories\Eloquent\MessageRepositoryEloquent;

use App\Repositories\Contracts\PrivateConversationRepositoryInterface;
use App\Repositories\Eloquent\PrivateConversationRepositoryEloquent;

use App\Repositories\Contracts\GroupRepositoryInterface;
use App\Repositories\Eloquent\GroupRepositoryEloquent;

use App\Repositories\Contracts\SidebarRepositoryInterface;
use App\Repositories\Eloquent\SidebarRepositoryEloquent;

use App\Repositories\Contracts\MessageAttachmentRepositoryInterface;
use App\Repositories\Eloquent\MessageAttachmentRepositoryEloquent;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            MessageRepositoryInterface::class,
            MessageRepositoryEloquent::class
        );

        $this->app->bind(
            PrivateConversationRepositoryInterface::class,
            PrivateConversationRepositoryEloquent::class
        );

        $this->app->bind(
            GroupRepositoryInterface::class,
            GroupRepositoryEloquent::class
        );

        $this->app->bind(
            SidebarRepositoryInterface::class,
            SidebarRepositoryEloquent::class
        );
        $this->app->bind(
            MessageAttachmentRepositoryInterface::class,
            MessageAttachmentRepositoryEloquent::class
        );
    }

    public function boot(): void
    {
        //
    }
}