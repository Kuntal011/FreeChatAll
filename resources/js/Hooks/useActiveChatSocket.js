import { useEffect } from "react";
import { useEventBus } from "@/EventBus";

// 👤 1. Dedicated User Logic Strategy
const subscribeToPrivateChannel = (Echo, conversation, emit) => {
    const channelName = `private.chat.${conversation.conversation_id}`;
    console.log("Creating subscription:", channelName);
    Echo.private(channelName)
        .subscribed(() => {
            console.log("SUBSCRIBED", {
                channel: channelName,
                time: Date.now(),
                random: Math.random(),
            });
        })
        .error((error) =>
            console.error(
                `User channel error for User ID ${conversation.id} | Conversation ID ${conversation.conversation_id}:`,
                error,
            ),
        )
        .listen(".message.created", (e) => {
            console.log("recived message private", e);
            handleIncomingMessage(e.data, conversation, emit);
        })
        .listen(".message.deleted", (e) => {
            console.log("recived deleted message private", e);
            emit('message.deleted.event',{message : e?.data})
        })
        .listen(".block-unblock.event", (e) => {
            console.log("recived deleted message private", e);
            emit('user.block-unblock.event',{status : e?.data})
        });

    return channelName;
};

// 👥 2. Dedicated Group Logic Strategy
const subscribeToGroupChannel = (Echo, conversation, emit) => {
    const channelName = `group.chat.${conversation.id}`;

    Echo.private(channelName)
        .subscribed(() => {
            console.log(`Subscribed to ${channelName}`);
        })
        .error((error) =>
            console.error(
                `User channel error for Group ID ${conversation.id}:`,
                error,
            ),
        )
        .listen(".message.created", (e) => {
            console.log("recived message group", e);
            handleIncomingMessage(e.data, conversation, emit);
        })
        .listen(".message.deleted", (e) => {
            console.log("recived deleted message group", e);
            emit('message.deleted.event',{message : e?.data})
        });

    return channelName;
};

// 🔔 Shared Message Distributor Engine
const handleIncomingMessage = (message, currentConversation, emit) => {
    console.log("messages is in handelmessagecomming", message);
    // ! emit message created event name - 'message.created.event'
    emit("message.created.event", {
        message: message,
        //! this is needed for identify selected conversation
        targetConversation: {
            type: currentConversation.type,
            id: currentConversation.id,
            conversation_id: currentConversation?.conversation_id ?? null,
        },
    });

   
};

// 🧲 Main Clean Hook Wrapper
export function useActiveChatSocket(conversation) {
    const { emit } = useEventBus();
    console.log("Mount socket effect", conversation);

    useEffect(() => {
        if (!conversation || !window.Echo) return;

        let channelName;

        if (conversation.type === "user") {
            channelName = subscribeToPrivateChannel(
                window.Echo,
                conversation,
                emit,
            );
        } else {
            channelName = subscribeToGroupChannel(
                window.Echo,
                conversation,
                emit,
            );
        }
        return () => {
            console.log("Leaving", channelName);
            window.Echo.leave(channelName);
        };
    }, [conversation?.type, conversation?.id, conversation?.conversation_id]);
}
