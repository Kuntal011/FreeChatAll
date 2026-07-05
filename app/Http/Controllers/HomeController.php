<?php

namespace App\Http\Controllers;

use App\Http\Resources\ConversationPreviewResource;
use App\Services\SidebarCacheService;
use App\Services\SidebarService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __construct(
        private SidebarService $sidebarService,
        // private SidebarCacheService $sidebarCache
    ) {}

    // public function home()
    // {
    //     // return Inertia::render('Dashboard');
    //     return inertia('Dashboard', [
    //         'conversations' => ConversationPreviewResource::collection(
    //             $this->sidebarService->getSidebarForUser(Auth::id())
    //         )->resolve(),
    //     ]);
    // }

    public function home()
    {
        $userId = Auth::id();
        $sidebarCache = SidebarCacheService::sidebarCache();
        $sidebar = $sidebarCache->get();
        if (empty($sidebar)) {
            $sidebar = $sidebarCache->remember($this->sidebarService->getSidebarForUser($userId));
        }

        return inertia('Dashboard', [
            'conversations' => array_values($sidebar),
        ]);
    }

    public function getSidebarData()
    {

        $userId = Auth::id();
        $sidebarCache = SidebarCacheService::sidebarCache();
        $sidebar = $sidebarCache->get();
        if (empty($sidebar)) {
            $sidebar = $sidebarCache->remember($this->sidebarService->getSidebarForUser($userId));
        }

        return response()->json([
            'conversations' => array_values($sidebar),
        ]);
        // return response()->json([
        //     'conversations' => ConversationPreviewResource::collection(
        //         $this->sidebarService->getSidebarForUser(Auth::id())
        //     )->resolve(),
        // ]);
    }
}
