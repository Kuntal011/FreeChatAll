import { useEffect } from "react";
import { useEventBus } from "@/EventBus";

export function useUserSocket(user) {
    const { emit } = useEventBus();

    useEffect(() => {
        if (!user || !window.Echo) return;

        const handleSidebarUpdate = (e) => {
            console.log("handelar emit hit");
            emit("sidebar.preview.update", {
                sidebarPreview: e.data,
            });
        };

        // const handleMessageDeleted = (e) => {
        //     console.log('event me delete ',e)
        //     emit("message.deleted.event", {
        //         message: e.data,
        //     });
        // };

        window.Echo.private(`user.${user.id}`)
            .subscribed(() => {
                console.log("Subscribed to user channel");
            })
            .error(console.error)
            .listen(
                ".sidebar.update.on.private.message.create",
                handleSidebarUpdate,
            )
            .listen(
                ".sidebar.update.on.group.message.create",
                handleSidebarUpdate,
            )
            .listen(
                ".sidebar.update.on.private.message.delete",
                handleSidebarUpdate,
            )
            .listen(
                ".sidebar.update.on.group.message.delete",
                handleSidebarUpdate,
            )

        return () => {
            window.Echo.leave(`private-user.${user.id}`);
        };
    }, [user?.id, emit]);
}
