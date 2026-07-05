import TextInput from "@/Components/TextInput";
import { PencilSquareIcon } from "@heroicons/react/24/solid";
import React from "react";
import ConversationItem from "./ConversationItem";

const Sidebar = ({
    filteredConversations = [],
    activeConversationKey = null,
    onSearch,
    isUserOnline,
}) => {
    return (
        <>
            <div
                className={`
                ${activeConversationKey ? "hidden md:flex" : "flex"} w-full md:w-[360px] shrink-0 flex-col  bg-slate-800 border-r border-slate-700 `}
            >
                <div className="flex items-center justify-between py-2 px-3 text-xl font-medium uppercase text-gray-300">
                    my Conversations
                    <div
                        className="tooltip tooltip-left"
                        data-tip="Create new Group"
                    >
                        <button
                            onClick={(ev) => emit("GroupModel.show", null)}
                            className="text-gray-400 hover:text-gray-200"
                        >
                            <PencilSquareIcon className="w-4 h-4 inline-block ml-2" />
                        </button>
                    </div>
                </div>

                <div className="p-3">
                    <TextInput
                        onChange={(e) => onSearch(e)}
                        placeholder="filter users and groups"
                        className="w-full"
                    />
                </div>

                <div className="flex-1 overflow-y-auto">
                    {filteredConversations?.map((conversation) => (
                        <ConversationItem
                            key={`${conversation?.type}_${conversation?.id}`}
                            conversation={conversation}
                            online={
                                conversation?.type === "user" &&
                                isUserOnline(conversation?.id)
                            }
                            activeConversationKey={activeConversationKey}
                        />
                    ))}
                </div>
            </div>
        </>
    );
};

export default Sidebar;
