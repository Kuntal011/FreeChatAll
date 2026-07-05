<?php

namespace App\Http\Controllers;

// use App\Http\Resources\ConversationPreviewResource;
// use App\Http\Resources\ConversationResource;
// use App\Http\Resources\GroupResource;
// use App\Repositories\Contracts\GroupRepositoryInterface;
// use App\Repositories\Contracts\PrivateConversationRepositoryInterface;
// use App\Repositories\Contracts\SidebarRepositoryInterface;
// use App\Services\GroupService;
// use App\Services\PrivateConversationService;
// use App\Services\SidebarService;
// use Illuminate\Http\Request;

use App\Http\Resources\ConversationResource;
use App\Http\Resources\GroupMemberResource;
use App\Http\Resources\GroupResource;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use App\Models\Conversation;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatService;
use App\Services\GroupService;
use App\Services\PrivateConversationService;
use App\Services\SidebarService;
use Illuminate\Support\Facades\Gate;

class testController extends Controller
{
    // public function __construct(
    //     private SidebarService $side,
    //     private PrivateConversationService $privateChatService,
    //     private PrivateConversationRepositoryInterface $privateRepo,
    //     private GroupService $groupService
    // )
    // {}

    // public function test()
    // {
    //     // return ConversationPreviewResource::collection($this->side->getSidebarForUser(1));
    //     // return $this->side->getPrivateConversationPreviewForId(3);
    //     // return $this->side->getGroupPreviewForId(1);
    //     // return $this->groupService->getGroupPreviewForId(1);
    //     // return $this->privateChatService->getPrivateConversationPreviewForId(3);
    //     // return new ConversationResource($this->privateChatService->getPrivateConversationPreviewForId(3));
    //     // return new GroupResource($this->groupService->getGroupPreviewForId(1));
    // }

    public function __construct(
        private PrivateConversationService $privateChatService,
        private ChatService $messageService,
        private SidebarService $sidebarService,
        private GroupService $groupService
    ) {}

    public function test()
    {

        $user = User::query()->find(1);
    //    $conversationId = request()->integer('conversation_id');
       $conversationId = 8;

        if ($conversationId) {
            Gate::authorize(
                'isUserPartOfPrivateConversation',
                $conversationId
            );
        }

        // $selectedPrivateConversation = $this->privateChatService->getPrivateConversationByUsersIds($user->id);
        // check conversation exsist in database or not then fetch messges ot return a []
        $messages = $conversationId
         ? $this->messageService->getPrivateConversationMessages($conversationId, 50)
         : null;

        //  private conversation resource or return a fallback;
        $selectedPrivateConversationResource = $conversationId
            ? (new ConversationResource(
                $this->privateChatService->getPrivateConversationPreviewForId($conversationId))
            )->resolve()
            : Conversation::currentFallbackPayload($user);

        //  create message resource or if not initialize 'data => []
        $selectedPrivateConversationMessageResource = $messages
            ? (new MessageCollection($messages))
            : ['data' => []];

        // return conponent with payload
        return [
            'selectedConversation' => $selectedPrivateConversationResource,
            'messages' => $selectedPrivateConversationMessageResource,
        ];

        $group = Group::query()->find(1);
        $messages = $group
            ? $this->messageservice->getGroupMessages($group->id, 50)
            : null;

        // get group resource
        $selectedGroupResource = $group
            ? (new GroupResource(
                // $group->load(['owner', 'lastMessage', 'members' => function ($query) {
                //     $query->where('users.id', Auth::id());
                // }])
                $this->groupService->getGroupPreviewForId($group->id)
            ))->resolve()
            : [];

        // create resource for messages
        $selectedGroupMessageResource = $messages
            ? new MessageCollection($messages)
            : ['data' => []];

        //  all user list of group
        $groupMembersList = $group
            ? GroupMemberResource::collection($this->groupService->getAllMembers($group))
            : [];

        return  [
            'selectedConversation' => [
                ...$selectedGroupResource,
                'groupMembers' => $groupMembersList,
            ],
            'messages' => $selectedGroupMessageResource,

        ];

    }
}
