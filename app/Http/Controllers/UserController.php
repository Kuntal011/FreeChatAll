<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlockUnblockUserRequest;
use App\Models\User;
use App\Services\PrivateConversationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function __construct(
        private PrivateConversationService $privateConversationServe
    ) {}

    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'is_admin' => ['boolean'],
        ]);

        // $rawPassword = Str::random(8);
        $rawPassword = '12345678';
        $data['password'] = bcrypt($rawPassword);
        $data['email_verified_at'] = now();

        $user = User::create($data);

        return redirect()->back();

    }

    public function changeRole(User $user)
    {
        $user->update(['is_admin' => ! (bool) $user->is_admin]);
        // $user->save();
        $message = 'User Role was Changed into'.($user->is_admin ? 'Admin' : 'Regular User');

        return response()->json(['message' => $message]);

    }

    public function blockUnblock(BlockUnblockUserRequest $request)
    {
        $request->validated();

        $blockedId = $request['blocked_id'];
        $conversationId = $request['conversation_id'];

        $response = $this->privateConversationServe->blockUnblockUser($blockedId, $conversationId);

        // $this->privateConversationServe->u
        // $message = null;
        // if ($user->blocked_at) {
        //     $user->blocked_at = null;
        //     $message = 'User '.$user->name.' Account is Activated';
        // } else {
        //     $user->blocked_at = now();
        //     $message = 'User '.$user->name.' Account is Blocked';
        // }

        // $user->save();

        // return response()->json(['message'=> $message]);
        return response()->json([
            'data' => $response ?? null,
        ]);
    }
}
