<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroupCanSendMessagesRequest;
use App\Http\Requests\StoreGroupRequest;
use App\Http\Requests\UpdateGroupRequest;
use App\Models\Group;
use App\Services\GroupService;

class GroupController extends Controller
{
    public function __construct(
        private GroupService $groupService
    ) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGroupRequest $request)
    {
        $data = $request->validated();
        $this->groupService->createGroup($data);

        return Redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGroupRequest $request, Group $group)
    {
        $data = $request->validated();
        $this->groupService->updateGroup($data, $group->id);

        return Redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group)
    {
        $this->groupService->deleteGroup($group->id);
        return response()->json([
            'message' => 'Group deletion scheduled.',
        ]);
    }

    public function canSendMessages(GroupCanSendMessagesRequest $request)
    {
        $validated = $request->validated();

        dd($validated);

    }
}
