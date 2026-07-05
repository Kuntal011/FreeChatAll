import { useEventBus } from "@/EventBus";
import MessageService from "@/services/MessageService";


export default function useMessageActions() {
    const { emit } = useEventBus();

    const sendMessage = async (formData) => {
        const { data } = await MessageService.send(formData);
        emit("message.created.event", data.message);
        return data.message;
    };

    const deleteMessage = async (messageId) => {
        const { data } = await MessageService.delete(messageId);
        emit("message.deleted.event", data);
        return data;
    };

    return {
        sendMessage,
        deleteMessage,
    };
}