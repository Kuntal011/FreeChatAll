import { useEffect, useRef, useState, useCallback } from "react";
import axios from "axios";
import { ChatBubbleLeftRightIcon } from "@heroicons/react/24/solid";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import ChatLayout from "@/Layouts/ChatLayout";
import ConversationHeader from "@/Components/App/ChatWindow/ConversationHeader";
import MessageItem from "@/Components/App/ChatWindow/MessageItem";
import MessageInput from "@/Components/App/ChatWindow/MessageInput";
import { useEventBus } from "@/EventBus";
import AttachmentPreviewModal from "@/Components/App/Preview/AttachmentPreviewModal";
import { usePage } from "@inertiajs/react";
import ChatWindow from "@/Components/App/ChatWindow/ChatWindow";
import SocketLayout from "@/Layouts/SocketLayout";

// function Dashboard({}) {
//     const page = usePage();
//     const selectedConversation = page.props.selectedConversation;
//     const groupMembers = selectedConversation?.groupMembers || [];
//     const selectedConversationProps = page.props.selectedConversation;
//     console.log("selectedconversation", selectedConversationProps);
//     const messages = page.props.messages;
//     console.log("messages ---", messages);

//     const [localMessages, setLocalMessages] = useState([]);
//     const [loading, setLoading] = useState(false);
//     const [noMoreMessages, setNoMoreMessages] = useState(false);
//     const [showAttachmentPreview, setShowAttachmentPreview] = useState(false);
//     const [hasLoadedOlder, setHasLoadedOlder] = useState(false);
//     const [previewAttachments, setPreviewAttachments] = useState(null);
//     const [nextCursor, setNextCursor] = useState(null);

//     const containerRef = useRef(null);
//     const topRef = useRef(null);
//     const isInitialLoad = useRef(false);
//     const isSwitchingChat = useRef(false); // 🌟 Lock to stop pagination during chat switching

//     const { on } = useEventBus();

//     // ================= INIT =================
//     useEffect(() => {
//         if (!messages?.data) return;

//         // 🌟 1. Lock down operations while switching
//         isSwitchingChat.current = true;
//         isInitialLoad.current = false;

//         // Instantly reset view to avoid cross-room visual ghosting
//         if (containerRef.current) {
//             containerRef.current.scrollTop = 0;
//         }

//         // 🌟 FIX: Shallow clone the data array to safely sort it chronologically
//         const sortedArray = [...messages.data].sort((a, b) => {
//             const dateDiff =
//                 new Date(a.created_at).getTime() -
//                 new Date(b.created_at).getTime();

//             if (dateDiff !== 0) {
//                 return dateDiff;
//             }

//             return Number(a.id) - Number(b.id);
//         });

//         // Pass the calculated array data directly to state
//         setLocalMessages(sortedArray);

//         setNextCursor(messages.meta?.next_cursor || null);
//         setNoMoreMessages(!messages.meta?.next_cursor);
//         setHasLoadedOlder(false);

//         // 🌟 2. Wait for the DOM to render, snap to bottom, then unlock safely
//         setTimeout(() => {
//             if (containerRef.current) {
//                 containerRef.current.scrollTop =
//                     containerRef.current.scrollHeight;
//             }

//             // Release both safety locks after layout settles at the bottom
//             requestAnimationFrame(() => {
//                 isSwitchingChat.current = false;
//                 isInitialLoad.current = true;
//             });
//         }, 60);
//     }, [messages?.data, selectedConversation?.id]);

//     // ================= REALTIME =================
//     useEffect(() => {
//         const offCreated = on("message.created", (message) => {
//             const isValid = selectedConversation?.is_group
//                 ? Number(message.group_id) === Number(selectedConversation.id)
//                 : Number(message.conversation_id) ===
//                   Number(selectedConversation.conversation_id);

//             if (isValid) {
//                 setLocalMessages((prev) => [...prev, message]);

//                 setTimeout(() => {
//                     if (containerRef.current) {
//                         containerRef.current.scrollTop =
//                             containerRef.current.scrollHeight;
//                     }
//                 }, 50);
//             }
//         });

//         const offDeleted = on("message.deleted", ({ message }) => {
//             const isValid = selectedConversation?.is_group
//                 ? Number(message.group_id) === Number(selectedConversation.id)
//                 : Number(message.conversation_id) ===
//                   Number(selectedConversation.conversation_id);

//             if (isValid) {
//                 setLocalMessages((prevMessage) =>
//                     prevMessage.filter(
//                         (m) => Number(m.id) !== Number(message.id),
//                     ),
//                 );

//                 setTimeout(() => {
//                     if (containerRef.current) {
//                         containerRef.current.scrollTop =
//                             containerRef.current.scrollHeight;
//                     }
//                 }, 50);
//             }
//         });

//         return () => {
//             offCreated();
//             offDeleted();
//         };
//     }, [selectedConversation]);

//     // ================= LOAD OLDER =================
//     const loadOlder = useCallback(async () => {
//         if (
//             loading ||
//             noMoreMessages ||
//             isSwitchingChat.current ||
//             !nextCursor
//         ) {
//             return;
//         }

//         const container = containerRef.current;

//         // Track visual context position relative to container bottom
//         const oldScrollHeight = container?.scrollHeight || 0;
//         const oldScrollTop = container?.scrollTop || 0;
//         const distanceFromBottom = oldScrollHeight - oldScrollTop;

//         setLoading(true);

//         try {
//             console.log("LOAD OLDER FIRED");
//             const res = await axios.get(
//                 route("message.loadOlderMessages", {
//                     cursor: nextCursor,
//                     roomId: selectedConversation.id,
//                     type: selectedConversation.type,
//                 }),
//             );

//             const newMessages = res.data?.data || [];
//             const updatedCursor = res.data?.meta?.next_cursor || null;

//             setNextCursor(updatedCursor);
//             setHasLoadedOlder(true);

//             if (!updatedCursor) {
//                 setNoMoreMessages(true);
//             }

//             if (newMessages.length === 0) {
//                 setNoMoreMessages(true);
//                 return;
//             }

//             isInitialLoad.current = false;

//             setLocalMessages((prev) => {
//                 const existingIds = new Set(prev.map((m) => Number(m.id)));

//                 const uniqueIncoming = newMessages.filter(
//                     (m) => !existingIds.has(Number(m.id)),
//                 );

//                 return [...prev, ...uniqueIncoming].sort((a, b) => {
//                     const dateDiff =
//                         new Date(a.created_at).getTime() -
//                         new Date(b.created_at).getTime();
//                     return dateDiff !== 0
//                         ? dateDiff
//                         : Number(a.id) - Number(b.id);
//                 });
//             });

//             // Restore scroll anchor right before browser paint frame
//             requestAnimationFrame(() => {
//                 if (!container) return;
//                 container.scrollTop =
//                     container.scrollHeight - distanceFromBottom;
//                 isInitialLoad.current = true;
//             });
//         } catch (err) {
//             console.log("Load older error:", err);
//         } finally {
//             setLoading(false);
//         }
//     }, [nextCursor, loading, noMoreMessages, selectedConversation]);

//     useEffect(() => {
//         console.table(
//             localMessages.map((m) => ({
//                 id: m.id,
//                 time: m.created_at,
//             })),
//         );
//     }, [localMessages]);

//     // ================= SCROLL TRIGGER =================
//     useEffect(() => {
//         const container = containerRef.current;
//         if (!container || noMoreMessages) return;

//         const observer = new IntersectionObserver(
//             (entries) => {
//                 if (!isInitialLoad.current || isSwitchingChat.current) return;

//                 if (entries[0].isIntersecting) {
//                         console.log("TOP INTERSECTED");
//                     observer.unobserve(entries[0].target);
//                     loadOlder();
//                 }
//             },
//             {
//                 root: container,
//                 threshold: 0,
//                 rootMargin: "100px 0px 0px 0px",
//             },
//         );

//         if (topRef.current) {
//             observer.observe(topRef.current);
//         }

//         return () => {
//             observer.disconnect();
//         };
//     }, [loadOlder, noMoreMessages, loading]);

//     const onAttachmentClick = (attachments, ind) => {
//         setPreviewAttachments({ attachments, ind });
//         setShowAttachmentPreview(true);
//     };

//     return (
//         <>
//             {!selectedConversation?.id && (
//                 <div className="flex flex-col items-center justify-center h-full opacity-40">
//                     <p className="text-4xl text-center py-3">
//                         Select a conversation to see Messages
//                     </p>
//                     <ChatBubbleLeftRightIcon className="w-24 h-24" />
//                 </div>
//             )}

//             {selectedConversation?.id && (
//                 <>
//                     <ConversationHeader
//                         selectedConversation={selectedConversation}
//                     />

//                     <div
//                         ref={containerRef}
//                         className="flex-1 overflow-y-auto p-4 relative"
//                     >
//                         <div ref={topRef} className="h-1"></div>

//                         {hasLoadedOlder && noMoreMessages && (
//                             <div className="text-center text-sm mt-8">
//                                 <span className="border-none rounded-xl bg-gray-400 py-1 px-2">
//                                     No More Messages Found
//                                 </span>
//                             </div>
//                         )}

//                         {loading && (
//                             <div className="absolute top-4 left-0 right-0 mx-auto w-max z-50 rounded-full bg-slate-800/80 px-4 py-1.5 text-center text-xs font-semibold text-white shadow-sm backdrop-blur-sm transition-all">
//                                 Loading older messages...
//                             </div>
//                         )}

//                         {localMessages.length === 0 && !loading && (
//                             <div className="text-center text-xl mt-8">
//                                 No Message Found
//                             </div>
//                         )}

//                         {localMessages.map((msg) => (
//                             <MessageItem
//                                 key={msg.id}
//                                 message={msg}
//                                 attachmentClick={onAttachmentClick}
//                             />
//                         ))}
//                     </div>

//                     <MessageInput conversation={selectedConversation} />
//                 </>
//             )}

//             {previewAttachments && (
//                 <AttachmentPreviewModal
//                     attachments={previewAttachments.attachments}
//                     index={previewAttachments.ind}
//                     show={showAttachmentPreview}
//                     onClose={() => setShowAttachmentPreview(false)}
//                 />
//             )}
//         </>
//     );
// }

function Dashboard({}) {
    const page = usePage();
    const selectedConversation = page.props.selectedConversation;
    const messages = page.props.messages || [];

    const handleDeleteGroup = async (conversationId) => {
        if (!window.confirm("Are you sure you want to delete this group?"))
            return;

        try {
            const { data } = await axios.delete(
                route("group.destroy", conversationId),
            );
            emit("toast.show", data.message);
        } catch (error) {
            console.error(error);
        }
    };

    return (
        <>
            <ChatWindow
                selectedConversation={selectedConversation}
                messages={messages}
                onDeleteGroup={handleDeleteGroup}
            />
        </>
    );
}

Dashboard.layout = (page) => {
    const selectedConversation = page.props.selectedConversation;
    return (
        <AuthenticatedLayout user={page.props.auth.user}>
            <SocketLayout selectedConversation={selectedConversation}>
                <ChatLayout
                    activeConversationKey={
                        selectedConversation
                            ? `${selectedConversation.type}_${selectedConversation.id}`
                            : null
                    }
                >
                    {page}
                </ChatLayout>
            </SocketLayout>
        </AuthenticatedLayout>
    );
};

export default Dashboard;
