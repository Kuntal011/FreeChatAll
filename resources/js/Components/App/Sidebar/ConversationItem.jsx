import { Link, router, usePage } from "@inertiajs/react";
import UserAvatar from "../User/UserAvatar";
import GroupAvatar from "../Group/GroupAvatar";
import UserOptionsDropdown from "../User/UserOptionsDropdown";
import { formatMessageDateShort } from "@/helpers";
import GroupOptionsDropdown from "../Group/GroupOptionsDropdown";
import React, { useEffect } from "react";

const ConversationItem = ({
    conversation = null,
    online = false,
    activeConversationKey,
}) => {
    const page = usePage();
    const authUser = page.props.auth.user;
    const currentKey = `${conversation.type}_${conversation.id}`;
    let classes = "border-transparent";

    if (activeConversationKey === currentKey) {
        classes = "border-blue-500 bg-black/40";
    }

    return (
        <Link
            href={
                conversation?.type === "group"
                    ? route("chat.group", conversation?.id)
                    : route("chat.user", conversation?.id)
            }
            preserveState
            className={
                "conversation-item flex items-center gap-2 p-2 text-gray-300 transition-all cursor-pointer hover:bg-black/20 " +
                classes
                // + (conversation.is_user && currentUser.is_admin ? ' pr-2' : ' pr-4')
            }
        >
            {conversation?.type === "user" && (
                <UserAvatar
                    userAvatar={conversation?.avatar_url}
                    userName={conversation?.name}
                    online={online}
                />
            )}
            {conversation?.type === "group" && (
                <GroupAvatar
                    groupName={conversation?.name}
                    GroupAvatar={conversation?.avatar_url}
                />
            )}
            <div
                className={
                    `flex-1 text-xs max-w-full overflow-hidden` +
                    (conversation?.type === "user" &&
                    !!conversation?.is_blocked_by_me
                        ? " opacity-50"
                        : "")
                }
            >
                <div className="flex gap-1 justify-between items-center">
                    <h3 className="text-sm font-semibold overflow-hidden text-nowrap text-ellipsis">
                        {conversation?.name}
                    </h3>
                    {conversation?.last_message_date && (
                        <span className="text-nowrap">
                            {formatMessageDateShort(
                                conversation?.last_message_date,
                            )}
                        </span>
                    )}
                </div>
                {conversation?.last_message && (
                    <p className="text-xs text-nowrap overflow-hidden text-ellipsis">
                        {conversation?.last_message}
                    </p>
                )}
            </div>
            {/* {conversation?.type === "user" && (
                <UserOptionsDropdown conversation={conversation} />
            )}
            {conversation?.type === "group" && (
                <GroupOptionsDropdown conversation={conversation} />
            )} */}
        </Link>
    );
};

export default React.memo(ConversationItem);
