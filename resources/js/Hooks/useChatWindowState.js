
import MessageService from "@/services/MessageService";
import { useEffect, useState, useRef, useCallback } from "react";

const useChatWindowState = ({ selectedConversation = null, messages = [] }) => {
    const [localMessages, setLocalMessages] = useState([]);
    const [loading, setLoading] = useState(false);
    const [noMoreMessages, setNoMoreMessages] = useState(false);
    const [showAttachmentPreview, setShowAttachmentPreview] = useState(false);
    const [hasLoadedOlder, setHasLoadedOlder] = useState(false);
    const [previewAttachments, setPreviewAttachments] = useState(null);
    const [nextCursor, setNextCursor] = useState(null);

    const containerRef = useRef(null);
    const topRef = useRef(null);
    const isInitialLoad = useRef(false);
    const isSwitchingChat = useRef(false);
    const shouldScrollToBottom = useRef(false);

    useEffect(() => {
        if (!messages?.data) return;

        isSwitchingChat.current = true;
        isInitialLoad.current = false;
        shouldScrollToBottom.current = true;

        if (containerRef.current) {
            containerRef.current.scrollTop = 0;
        }

        const sortedArray = [...messages.data].reverse();
        // Pass the calculated array data directly to state
        setLocalMessages(sortedArray);
        setNextCursor(messages?.next_cursor || null);
        setNoMoreMessages(!messages.has_more);
        setHasLoadedOlder(false);
    }, [messages?.data, selectedConversation?.id, selectedConversation?.type]);

    useEffect(() => {
        if (!localMessages.length) return;
        if (!shouldScrollToBottom.current) return;

        requestAnimationFrame(() => {
            if (containerRef.current) {
                containerRef.current.scrollTop =
                    containerRef.current.scrollHeight;
            }

            isSwitchingChat.current = false;
            isInitialLoad.current = true;
        });
    }, [localMessages, localMessages.length]);

    const loadOlder = useCallback(async () => {
        if (
            loading ||
            noMoreMessages ||
            isSwitchingChat.current ||
            !nextCursor
        ) {
            return;
        }

        const container = containerRef.current;

        // Track visual context position relative to container bottom
        const oldScrollHeight = container?.scrollHeight || 0;
        const oldScrollTop = container?.scrollTop || 0;
        const distanceFromBottom = oldScrollHeight - oldScrollTop;

        setLoading(true);

        try {
            const response = await MessageService.loadOlderMessages({
                cursor: nextCursor,
                roomId: selectedConversation.id,
                type: selectedConversation.type,
            });

            if (response.success) {
                const newMessages = response.data?.data || [];
                const updatedCursor = response.data?.next_cursor || null;
                const hasMore = response.data?.has_more;

                setNextCursor(updatedCursor);
                setHasLoadedOlder(true);
                setNoMoreMessages(!hasMore);

                if (newMessages.length === 0) {
                    setNoMoreMessages(true);
                    return;
                }

                isInitialLoad.current = false;
                shouldScrollToBottom.current = false;

                setLocalMessages((prev) => {
                    const olderMessages = [...newMessages].reverse();
                    const existing = new Set(prev.map((m) => m.id));
                    return [
                        ...olderMessages.filter((m) => !existing.has(m.id)),
                        ...prev,
                    ];
                });

                // Restore scroll anchor right before browser paint frame
                requestAnimationFrame(() => {
                    if (!container) return;
                    container.scrollTop =
                        container.scrollHeight - distanceFromBottom;
                    isInitialLoad.current = true;
                });
            } else {
                console.log("Load older error:", response.error?.message);
            }
        } finally {
            setLoading(false);
        }
    }, [nextCursor, loading, noMoreMessages, selectedConversation]);

    // ================= SCROLL TRIGGER =================
    useEffect(() => {
        const container = containerRef.current;
        if (!container || noMoreMessages) return;

        const observer = new IntersectionObserver(
            (entries) => {
                if (!isInitialLoad.current || isSwitchingChat.current) return;

                if (entries[0].isIntersecting) {
                    console.log("TOP INTERSECTED");
                    observer.unobserve(entries[0].target);
                    loadOlder();
                }
            },
            {
                root: container,
                threshold: 0,
                rootMargin: "100px 0px 0px 0px",
            },
        );

        if (topRef.current) {
            observer.observe(topRef.current);
        }

        return () => {
            observer.disconnect();
        };
    }, [loadOlder, noMoreMessages, loading]);

    const onAttachmentClick = useCallback((attachments, ind) => {
        setPreviewAttachments({ attachments, ind });
        setShowAttachmentPreview(true);
    },[]);

    return {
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
    };
};

export default useChatWindowState;
