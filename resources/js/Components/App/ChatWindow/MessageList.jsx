import React from "react";
import MessageItem from "./MessageItem";

const MessageList = ({
    messages,
    loading,
    hasLoadedOlder,
    noMoreMessages,
    onAttachmentClick,
}) => {
    return (
        <>
            {loading && (
                <div className="absolute top-4 left-0 right-0 mx-auto w-max z-50 rounded-full bg-slate-800/80 px-4 py-1.5 text-center text-xs font-semibold text-white shadow-sm backdrop-blur-sm transition-all">
                    Loading older messages...
                </div>
            )}

            {hasLoadedOlder && noMoreMessages && (
                <div className="text-center text-sm mt-8">
                    <span className="border-none rounded-xl bg-gray-400 py-1 px-2">
                        No More Messages Found
                    </span>
                </div>
            )}

            {messages.length === 0 && !loading && (
                <div className="text-center text-xl mt-8">No Message Found</div>
            )}

            {messages.map((message) => (
                <MessageItem
                    key={message.id}
                    message={message}
                    attachmentClick={onAttachmentClick}
                />
            ))}
        </>
    );
};

export default MessageList;
