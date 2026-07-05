<?php

namespace App\Http\Controllers;

use App\Events\SoketMessage;
use App\Http\Requests\MessageRequest;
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
use App\Services\SidebarCacheService;
use App\Services\SidebarService;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function __construct(
        private PrivateConversationService $privateChatService,
        private ChatService $messageService,
        private SidebarService $sidebarService,
        private GroupService $groupService
    ) {}

    public function openPrivateChat(User $user)
    {
        // $conversationId = request()->integer('conversation_id');
        $selectedConversation = $this->privateChatService->getPrivateConversationByUsersIds($user->id);

        if ($selectedConversation) {
            Gate::authorize(
                'isUserPartOfPrivateConversation',
                $selectedConversation->id
            );
        }

        // check conversation exsist in database or not then fetch messges ot return a []
        $messages = $selectedConversation
         ? $this->messageService->getPrivateConversationMessages($selectedConversation->id, 30)
         : null;

        //  private conversation resource or return a fallback;
        $selectedPrivateConversationResource = $selectedConversation->id
            ? (new ConversationResource(
                $this->privateChatService->getPrivateConversationPreviewForId($selectedConversation->id))
            )->resolve()
            : Conversation::currentFallbackPayload($user);

        //  create message resource or if not initialize 'data => []
        $selectedPrivateConversationMessageResource = $messages
            ? (new MessageCollection($messages))
            : ['data' => []];

        // return conponent with payload
        return inertia('Dashboard', [
            'selectedConversation' => $selectedPrivateConversationResource,
            'messages' => $selectedPrivateConversationMessageResource,
        ]);
    }

    public function openGroupChat(Group $group)
    {

        $messages = $group
            ? $this->messageService->getGroupMessages($group->id, 30)
            : null;

        // get group resource
        $selectedGroupResource = $group
            ? (new GroupResource(
                $this->groupService->getGroupPreviewForId($group->id)
            ))->resolve()
            : [];

        // create resource for messages
        $selectedGroupMessageResource = $messages
            ? new MessageCollection($messages)
            : ['data' => []];

        //  all user list of group
        $groupMembers = $group
            ? GroupMemberResource::collection($this->groupService->getAllMembers($group))
            : [];

        return inertia('Dashboard', [
            'selectedConversation' => [
                ...$selectedGroupResource,
                'groupMembers' => $groupMembers,
            ],
            'messages' => $selectedGroupMessageResource,
        ]);

    }

    public function loadOlderMessages(string $roomType, int $roomId)
    {
        $cursorStr = request()->query('cursor');
        $messages = $this->messageService->getOlderMessages($roomType, $roomId, 50, $cursorStr);

        $olderMessageResource = $messages
            ? new MessageCollection($messages)
            : ['data' => []];

        return $olderMessageResource;
    }

    // public function store(MessageRequest $request)
    // {
    //     $data = $request->validated();

    //     // // dd($data);
    //     // $message = $this->messageService->sendMessage($data);

    //     // // SoketMessage::dispatch($message);

    //     // return response()->json([
    //     //     'message' => 'Message sent successfully.',
    //     //     'data' => new MessageResource($message),
    //     // ]);
    //     $start = microtime(true);

    //     $response = $this->messageService->sendMessage($data);

    //     logger()->debug(
    //         'ChatService total: '.
    //         ((microtime(true) - $start) * 1000).' ms'
    //     );

    //     // SoketMessage::dispatch($message);
    //     // $sidebar = SidebarCacheService::sidebarCache()->get();
    //     // dd(
    //     //     $response['sidebar_key'],
    //     //     array_keys($sidebar),
    //     //     $sidebar
    //     // );
    //     logger()->debug('Returning response');
    //     return response()->json([
    //         'message' => 'Message sent successfully.',
    //         'data' => new MessageResource($response['message']),
    //         'conversation' => $response['authUserbroadcastPayload'] ?? null,
    //     ]);
    // }
    public function store(MessageRequest $request)
    {
        $t = microtime(true);

        logger()->debug('Controller start');
        $validated = $request->validated();
        $response = $this->messageService->sendMessage($validated);

        logger()->debug(
            'ChatService returned: '.
            ((microtime(true) - $t) * 1000).' ms'
        );

        $t = microtime(true);

        $json = response()->json([
            'message' => 'Message sent successfully.',
            'data' => new MessageResource($response['message']),
            'conversation' => $response['authUserbroadcastPayload'],
        ]);

        logger()->debug(
            'response()->json(): '.
            ((microtime(true) - $t) * 1000).' ms'
        );

        return $json;
    }

    public function destroy(Message $message)
    {
        $response = $this->messageService->deleteMessage($message->id);
    //   dd($response);
        return response()->json([
            'conversation' => $response['authUserbroadcastPayload'] ?? [],
            // 'messageId' => $response['messageId'],
        ]);

    }
}
