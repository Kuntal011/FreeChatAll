import { useActiveChatSocket } from "@/Hooks/useActiveChatSocket";
import { useUserSocket } from "@/Hooks/useUserSocket";
import { usePage } from "@inertiajs/react";

export default function SocketLayout({ children, selectedConversation }) {
    const user = usePage().props.auth.user;
    useActiveChatSocket(selectedConversation);
    useUserSocket(user);

    return children;
}
