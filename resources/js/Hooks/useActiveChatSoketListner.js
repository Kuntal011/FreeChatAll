import { useEventBus } from "@/EventBus";
import { useEffect } from "react";

export function useActiveChatSoketListner({
    conversation = null,
    setLocalMessages,
}) {
    const { on } = useEventBus();

    useEffect(() => {
        if (!conversation) return;
        const offMessageCreated = on("message.created.event", ({ message }) => {
            
            const isTarget =
      
                conversation.type === "group"
                    ? Number(conversation.id) === Number(message?.group_id)
                    : Number(conversation.conversation_id) ===
                      Number(message?.conversation_id);

            if (!isTarget) return;

            setLocalMessages((prev) => [...prev, message]);
   
        });

        const offMessageDeleted = on("message.deleted.event", ({ message }) => {
            console.log('in message delete event on handelar',message)
            const isTarget =
      
                conversation.type === "group"
                    ? Number(conversation.id) === Number(message?.group_id)
                    : Number(conversation.conversation_id) ===
                      Number(message?.conversation_id);

            if (isTarget) {
                setLocalMessages((prevMessage) =>
                    prevMessage.filter(
                        (m) => Number(m.id) !== Number(message.id),
                    ),
                );

            }
        });

        return () => {
            offMessageCreated();
            offMessageDeleted();
        };
    }, [
        conversation?.id,
        conversation?.type,
        conversation?.conversation_id,
        on,
    ]);
}
