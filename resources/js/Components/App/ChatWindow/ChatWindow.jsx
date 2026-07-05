import ConversationHeader from "./ConversationHeader";
import React, { useRef, useEffect, useState, useCallback } from "react";
import MessageList from "./MessageList";
import { ChatBubbleLeftRightIcon } from "@heroicons/react/24/solid";
import MessageInput from "./MessageInput";
import { useEventBus } from "@/EventBus";
import AttachmentPreviewModal from "../Preview/AttachmentPreviewModal";
import useChatWindowState from "@/Hooks/useChatWindowState";
import { useActiveChatSocket } from "@/Hooks/useActiveChatSocket";
import { useActiveChatSoketListner } from "@/Hooks/useActiveChatSoketListner";

const ChatWindow = ({
    selectedConversation = null,
    messages = [],
    onDeletegroup,
}) => {
    const {
        localMessages,
        setLocalMessages,
        loading,
        noMoreMessages,
        hasLoadedOlder,
        containerRef,
        topRef,
        previewAttachments,
        showAttachmentPreview,
        setShowAttachmentPreview,
        onAttachmentClick,
    } = useChatWindowState({
        selectedConversation: selectedConversation,
        messages: messages,
    });

    const { on, emit } = useEventBus();
    // ! this create chat window active for broadcast for selected conversation
    // useActiveChatSocket(selectedConversation);

    // useEffect(() => {
    //     // console.log("effect fired");
    //     // console.log("container", containerRef.current);
    //     // console.log("messages", messages?.data?.length);

    //     if (!messages?.data) return;

    //     isSwitchingChat.current = true;
    //     isInitialLoad.current = false;
    //     shouldScrollToBottom.current = true;

    //     if (containerRef.current) {
    //         containerRef.current.scrollTop = 0;
    //     }

    //     const sortedArray = [...messages.data].reverse();
    //     // Pass the calculated array data directly to state
    //     setLocalMessages(sortedArray);
    //     setNextCursor(messages?.next_cursor || null);
    //     setNoMoreMessages(!messages.has_more);
    //     setHasLoadedOlder(false);
    // }, [messages?.data, selectedConversation?.id, selectedConversation?.type]);

    // useEffect(() => {
    //     if (!localMessages.length) return;
    //     if (!shouldScrollToBottom.current) return;

    //     requestAnimationFrame(() => {
    //         if (containerRef.current) {
    //             containerRef.current.scrollTop =
    //                 containerRef.current.scrollHeight;
    //         }

    //         isSwitchingChat.current = false;
    //         isInitialLoad.current = true;
    //     });
    //     // }, [selectedConversation?.id, localMessages.length]);
    // }, [localMessages, localMessages.length]);

    // const loadOlder = useCallback(async () => {
    //     if (
    //         loading ||
    //         noMoreMessages ||
    //         isSwitchingChat.current ||
    //         !nextCursor
    //     ) {
    //         return;
    //     }

    //     const container = containerRef.current;

    //     // Track visual context position relative to container bottom
    //     const oldScrollHeight = container?.scrollHeight || 0;
    //     const oldScrollTop = container?.scrollTop || 0;
    //     const distanceFromBottom = oldScrollHeight - oldScrollTop;

    //     setLoading(true);

    //     try {
    //         // console.log("LOAD OLDER FIRED");
    //         const res = await axios.get(
    //             route("message.loadOlderMessages", {
    //                 cursor: nextCursor,
    //                 roomId: selectedConversation.id,
    //                 type: selectedConversation.type,
    //             }),
    //         );

    //         const newMessages = res.data?.data || [];
    //         const updatedCursor = res.data?.next_cursor || null;

    //         setNextCursor(updatedCursor);
    //         setHasLoadedOlder(true);

    //         if (!updatedCursor) {
    //             setNoMoreMessages(true);
    //         }

    //         if (newMessages.length === 0) {
    //             setNoMoreMessages(true);
    //             return;
    //         }

    //         isInitialLoad.current = false;
    //         shouldScrollToBottom.current = false;

    //         setLocalMessages((prev) => {
    //             const olderMessages = [...newMessages].reverse();
    //             const existing = new Set(prev.map((m) => m.id));
    //             return [
    //                 ...olderMessages.filter((m) => !existing.has(m.id)),
    //                 ...prev,
    //             ];
    //         });

    //         // Restore scroll anchor right before browser paint frame
    //         requestAnimationFrame(() => {
    //             if (!container) return;
    //             container.scrollTop =
    //                 container.scrollHeight - distanceFromBottom;
    //             isInitialLoad.current = true;
    //         });
    //     } catch (err) {
    //         console.log("Load older error:", err);
    //     } finally {
    //         setLoading(false);
    //     }
    // }, [nextCursor, loading, noMoreMessages, selectedConversation]);

    // // ================= SCROLL TRIGGER =================
    // useEffect(() => {
    //     const container = containerRef.current;
    //     if (!container || noMoreMessages) return;

    //     const observer = new IntersectionObserver(
    //         (entries) => {
    //             if (!isInitialLoad.current || isSwitchingChat.current) return;

    //             if (entries[0].isIntersecting) {
    //                 console.log("TOP INTERSECTED");
    //                 observer.unobserve(entries[0].target);
    //                 loadOlder();
    //             }
    //         },
    //         {
    //             root: container,
    //             threshold: 0,
    //             rootMargin: "100px 0px 0px 0px",
    //         },
    //     );

    //     if (topRef.current) {
    //         observer.observe(topRef.current);
    //     }

    //     return () => {
    //         observer.disconnect();
    //     };
    // }, [loadOlder, noMoreMessages, loading]);

    // const onAttachmentClick = (attachments, ind) => {
    //     setPreviewAttachments({ attachments, ind });
    //     setShowAttachmentPreview(true);
    // };

    // useEffect(() => {

    //     const offMessageCreated = on(
    //         "message.created.event",
    //         ({ message, targetConversation }) => {
    //             const isTarget =
    //                 selectedConversation.type === targetConversation.type &&
    //                 (selectedConversation.type === "group"
    //                     ? Number(selectedConversation.id) ===
    //                       Number(targetConversation.id)
    //                     : Number(selectedConversation.conversation_id) ===
    //                       Number(targetConversation.conversation_id));

    //             if (!isTarget) return;

    //             setLocalMessages((prev) => [...prev, message]);
    //         },
    //     );

    //     // const offMessageDeleted = on("message.deleted", ({ message }) => {
    //     //     const isValid = selectedConversation?.is_group
    //     //         ? Number(message.group_id) === Number(selectedConversation.id)
    //     //         : Number(message.conversation_id) ===
    //     //           Number(selectedConversation.conversation_id);

    //     //     if (isValid) {
    //     //         setLocalMessages((prevMessage) =>
    //     //             prevMessage.filter(
    //     //                 (m) => Number(m.id) !== Number(message.id),
    //     //             ),
    //     //         );

    //     //         requestAnimationFrame(() => {
    //     //             if (containerRef.current) {
    //     //                 containerRef.current.scrollTop =
    //     //                     containerRef.current.scrollHeight;
    //     //             }
    //     //         });
    //     //     }
    //     // });

    //     return () => {
    //         offMessageCreated();
    //         // offMessageDeleted();
    //     };
    // }, [selectedConversation?.id, selectedConversation?.type, on]);

    useActiveChatSoketListner({
        conversation: selectedConversation,
        setLocalMessages: setLocalMessages,
    });

    // console.log("localmessages", localMessages);
    return (
        <>
            {!selectedConversation?.id && (
                <div className="flex flex-col items-center justify-center h-full opacity-40">
                    <p className="text-4xl text-center py-3">
                        Select a conversation to see Messages
                    </p>
                    <ChatBubbleLeftRightIcon className="w-24 h-24" />
                </div>
            )}

            {selectedConversation?.id && (
                <>
                    <ConversationHeader
                        selectedConversation={selectedConversation}
                        onDeletegroup={onDeletegroup}
                    />
                    <div
                        ref={containerRef}
                        className="flex-1 overflow-y-auto p-4 relative z-20"
                    >
                        <div ref={topRef} className="h-1"></div>

                        <MessageList
                            messages={localMessages}
                            loading={loading}
                            hasLoadedOlder={hasLoadedOlder}
                            noMoreMessages={noMoreMessages}
                            onAttachmentClick={onAttachmentClick}
                        />
                    </div>

                    <MessageInput conversation={selectedConversation} />
                </>
            )}

            {previewAttachments && (
                <AttachmentPreviewModal
                    attachments={previewAttachments.attachments}
                    index={previewAttachments.ind}
                    show={showAttachmentPreview}
                    onClose={() => setShowAttachmentPreview(false)}
                />
            )}
        </>
    );
};

export default ChatWindow;
