import { usePage } from "@inertiajs/react";
import ReactMarkdown from "react-markdown";
import React from "react";
import UserAvatar from "../User/UserAvatar";
import { formatMessageDateShort } from "@/helpers";
import MessageAttachments from "./MessageAttachments";
import MessageOptionsDropdown from "./MessageOptionsDropdown";

const MessageItem = ({ message = {}, attachmentClick }) => {
    const page = usePage();
    const authUser = page.props.auth.user;
    console.log("message in item ", message);

    return (
        <div
            className={
                `chat mt-2 ` +
                (message?.sender?.id === authUser.id
                    ? `chat-end`
                    : `chat-start`)
            }
        >
            <div className="chat-image avatar">
                <UserAvatar
                    userName={message?.sender?.name}
                    userAvatar={message?.sender?.avatar_url}
                />
            </div>
            <div className={`chat-header`}>
                {message?.sender?.id != authUser.id
                    ? message?.sender?.name
                    : ``}
                <time className={`text-xs opacity-50 ml-2`}>
                    {formatMessageDateShort(message.created_at)}
                </time>
            </div>
            <div
                className={
                    `chat-bubble rounded-xl relative max-w-[75%] break-words ` +
                    (message?.sender?.id === authUser.id
                        ? `chat-bubble-info !rounded-br-none `
                        : `chat-bubble-primary !rounded-bl-none`)
                }
            >
                {message?.sender?.id === authUser.id && (
                    <MessageOptionsDropdown message={message} />
                )}

                <div className={`chat-message`}>
                    <div className={`chat-message-content`}>
                        <ReactMarkdown>{message.message}</ReactMarkdown>
                    </div>
                    <MessageAttachments
                        attachments={message.attachments}
                        attachmentClick={attachmentClick}
                    />
                </div>
            </div>
        </div>
    );
};

export default React.memo(MessageItem);
