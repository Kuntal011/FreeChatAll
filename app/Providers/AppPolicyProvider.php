<?php

namespace App\Providers;

use App\Policies\GroupPolicy;
use App\Policies\MessagePolicy;
use App\Policies\PrivateConversationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppPolicyProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('isGroupMember', [GroupPolicy::class, 'isGroupMember']);
        Gate::define('isGroupAdmin', [GroupPolicy::class, 'isGroupAdmin']);
        Gate::define('isGroupOwner', [GroupPolicy::class, 'isGroupOwner']);
        Gate::define('canSendMessage', [GroupPolicy::class, 'canSendMessage']);
        Gate::define('isNotOwner', [GroupPolicy::class, 'isNotOwner']);

        Gate::define('isUserPartOfPrivateConversation', [PrivateConversationPolicy::class, 'isUserPartOfPrivateConversation']);
        Gate::define('isBlocked', [PrivateConversationPolicy::class, 'isBlocked']);

        Gate::define('sendToGroup', [MessagePolicy::class, 'sendToGroup']);
        Gate::define('sendToConversation', [MessagePolicy::class, 'sendToConversation']);
        Gate::define('deleteMessage', [MessagePolicy::class, 'deleteMessage']);
    }
}
