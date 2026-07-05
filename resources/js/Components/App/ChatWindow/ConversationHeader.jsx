import { Link, usePage } from "@inertiajs/react";
import {
    ArrowLeftIcon,
    PencilSquareIcon,
    TrashIcon,
} from "@heroicons/react/24/solid";
import UserAvatar from "../User/UserAvatar";
import GroupAvatar from "../Group/GroupAvatar";
import axios from "axios";
import GroupDescriptionPopover from "../Group/GroupDescriptionPopover";
import GroupMembersPopover from "../Group/GroupMembersPopover";
import { useEventBus } from "@/EventBus";
import { useEffect, useState } from "react";
import UserOptionsDropdown from "../User/UserOptionsDropdown";

const ConversationHeader = ({ selectedConversation = null, onDeletegroup }) => {
    //  main variables
    const page = usePage();
    const authUser = page.props.auth.user;
    const { on, emit } = useEventBus();
    const groupMembers = selectedConversation?.groupMembers || [];
    // console.log("groupMembers", groupMembers);

    if (!selectedConversation) return null;

    return (
        <>
            {selectedConversation?.id && (
                <div
                    className={`p-3 justify-between flex items-center border-b border-slate-700`}
                >
                    <div className={`flex items-center gap-3`}>
                        <Link
                            href={route("dashboard")}
                            className={`inline-block  sm:hidden`}
                        >
                            <ArrowLeftIcon className="w-6" />
                        </Link>
                        {selectedConversation?.type === "user" && (
                            <UserAvatar
                                userName={selectedConversation?.name}
                                userAvatar={selectedConversation?.avatar_url}
                            />
                        )}
                        {selectedConversation?.type === "group" && (
                            <GroupAvatar
                                groupName={selectedConversation?.name}
                                groupAvatar={selectedConversation?.avatar_url}
                            />
                        )}
                        <div>
                            <h3>{selectedConversation?.name}</h3>
                            {selectedConversation?.type === "group" && (
                                <p className={`text-xs text-gray-500`}>
                                    You + {groupMembers?.data?.length - 1}{" "}
                                    members
                                </p>
                            )}
                        </div>
                    </div>

                    {selectedConversation?.type === "user" && (
                        <UserOptionsDropdown conversation={selectedConversation} />
                    )}

                    {selectedConversation?.type === "group" && (
                        <div className="flex gap-3">
                            <GroupDescriptionPopover
                                description={selectedConversation?.description}
                            />
                            {groupMembers && (
                                <GroupMembersPopover
                                    groupMembers={groupMembers?.data}
                                    authGroupContext={
                                        selectedConversation?.group_context
                                    }
                                />
                            )}
                            {selectedConversation?.group_context?.role ===
                                "admin" && (
                                <>
                                    <div
                                        className="tooltip tooltip-left"
                                        data-tip="Edit Group"
                                    >
                                        <button
                                            className="text-gray-400 hover:text-gray-200"
                                            onClick={(ev) =>
                                                emit(
                                                    "GroupModel.show",
                                                    selectedConversation,
                                                )
                                            }
                                        >
                                            <PencilSquareIcon className="w-5" />
                                        </button>
                                    </div>
                                    {Number(selectedConversation?.owner_id) ===
                                        Number(authUser?.id) && (
                                        <div
                                            className="tooltip tooltip-left"
                                            data-tip="Delete Group"
                                        >
                                            <button
                                                className="text-gray-400 hover:text-gray-200"
                                                onClick={() =>
                                                    onDeletegroup(
                                                        selectedConversation?.id,
                                                    )
                                                }
                                            >
                                                <TrashIcon className="w-5" />
                                            </button>
                                        </div>
                                    )}
                                </>
                            )}
                        </div>
                    )}
                </div>
            )}
        </>
    );
};

export default ConversationHeader;
