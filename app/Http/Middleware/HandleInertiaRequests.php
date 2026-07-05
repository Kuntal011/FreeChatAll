<?php

namespace App\Http\Middleware;

use App\Http\Resources\ConversationPreviewResource;
use App\Repositories\Contracts\SidebarRepositoryInterface;
// use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => Auth::id() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'avatar_url' => $request->user()->avatar ? asset(Storage::url($request->user()->avatar)) : null,
                    'is_admin' => (bool) $request->user()->is_admin,
                    'created_at' => $request->user()->created_at,
                    'updated_at' => $request->user()->updated_at,
                ] : null,
            ],
            //  global conversation payload .
            // 'conversations' => fn () => $request->user()
            //     ? Inertia::lazy(fn () => ConversationPreviewResource::collection(
            //         app(SidebarRepositoryInterface::class)->getSidebarForUser($request->user()->id)
            //     )->resolve())
            //     : [],

        ];
    }
}
