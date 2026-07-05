import { useEventBus } from "@/EventBus";
import { useEffect, useState } from "react";
import { v4 as uuidv4 } from "uuid";
import UserAvatar from "./User/UserAvatar";
import { Link } from "@inertiajs/react";

const NewMessageNotification = ({ message }) => {
    const { on } = useEventBus();
    const [toasts, setToasts] = useState([]);

    useEffect(() => {
        on("newMessageNotification", ({ message, user, group_id }) => {
            const uuid = uuidv4();

            setToasts((oldToasts) => [
                ...oldToasts,
                { message, uuid, user, group_id },
            ]);

            setTimeout(() => {
                setToasts((oldToasts) =>
                    oldToasts.filter((toast) => toast.uuid !== uuid),
                );
            }, 4000);
        });
    }, [on]);

    return (
        <div className="toast min-w-[240px] toast-top toast-center z-50">
            {toasts.map((toast, index) => (
                <div
                    className="alert alert-success py-3 px-4 text-gray-100 rounded-md capitalize"
                    key={toast.uuid}
                >
                    <Link
                        href={
                            toast.group_id
                                ? route("chat.group", toast.group_id)
                                : route("chat.user", toast.user.id)
                        }
                        className="flex items-center gap-2"
                    >
                        <UserAvatar user={toast.user} />
                        <span>{toast.message}</span>
                    </Link>
                </div>
            ))}
        </div>
    );
};

export default NewMessageNotification;
