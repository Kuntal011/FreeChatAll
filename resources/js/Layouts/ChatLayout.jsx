import { router, usePage } from "@inertiajs/react";
import AuthenticatedLayout from "./AuthenticatedLayout";
import { useEffect, useState, useMemo } from "react";
import Echo from "laravel-echo";
import { PencilSquareIcon } from "@heroicons/react/16/solid";
import TextInput from "@/Components/TextInput";
import ConversationItem from "@/Components/App/Sidebar/ConversationItem";
import { useEventBus } from "@/EventBus";
import axios from "axios";
import Sidebar from "@/Components/App/Sidebar/Sidebar";
import GroupModal from "@/Components/App/Group/GroupModal";

const ChatLayout = ({ children, activeConversationKey }) => {
    const page = usePage();
    const conversationList = page.props.conversations ?? null;
    const [onlineUsers, setOnlineUsers] = useState({});

    const [sidebarConversations, setSidebarConversations] = useState(null);

    const [selectedSidebarConversations, setSelectedSidebarConversations] =
        useState(null);
    const [showGroupModel, setShowGroupModel] = useState(false);
    const [search, setSearch] = useState("");
    const { on, emit } = useEventBus();

    const isUserOnline = (userId) => (onlineUsers[userId] ? true : false);


    const filteredConversations = useMemo(() => {
        return sidebarConversations?.filter(
            (conversation) =>
                !search.trim() ||
                conversation.name?.toLowerCase().includes(search.toLowerCase()),
        );
    }, [sidebarConversations, search]);


    const onSearch = (ev) => {
        setSearch(ev.target.value);
    };

    const sortSidebarConversations = (conversations) => {
        return [...conversations].sort((a, b) => {

            if (a.last_message_date && b.last_message_date) {
                return b.last_message_date.localeCompare(a.last_message_date);
            }

            if (a.last_message_date) return -1;
            if (b.last_message_date) return 1;

            return 0;
        });
    };

    useEffect(() => {
        if (conversationList) {
            setSidebarConversations(sortSidebarConversations(conversationList));
            return;
        }
        axios
            .get(route("sidebar.data"))
            .then((res) => {
                setSidebarConversations(
                    sortSidebarConversations(res.data.conversations),
                );
            })
            .catch(console.error);
    }, []);

    useEffect(() => {
        window.Echo.join("online")
            .here((users) => {
            
                const onlineUsers = Object.fromEntries(
                    users.map((user) => [user.id, user]),
                );
                setOnlineUsers((prevOnlineUsers) => {
                    return { ...prevOnlineUsers, ...onlineUsers };
                });
            })
            .joining((user) => {
            
                setOnlineUsers((prevOnlineUsers) => {
                    const updatedUsers = {
                        ...prevOnlineUsers,
                        [user.id]: user,
                    };
              
                    return updatedUsers;
                });
            })
            .leaving((user) => {
    
                setOnlineUsers((prevOnlineUsers) => {
                    const updatedUsers = { ...prevOnlineUsers };
                    delete updatedUsers[user.id];
                    return updatedUsers;
                });
            })
            .error((error) => {
                console.log("error", error);
            });

        return () => {
            window.Echo.leave("online");
        };
    }, []);

    const sidebarUpdate = ({ sidebarPreview }) => {
        setSidebarConversations((prev) => {
            const updated = prev.map((conversation) => {
                const isTarget =
                    conversation.type === sidebarPreview.type &&
                    (conversation.type === "group"
                        ? Number(conversation.id) === Number(sidebarPreview.id)
                        : Number(conversation.conversation_id) ===
                          Number(sidebarPreview.conversation_id));

                return isTarget ? sidebarPreview : conversation;
            });

            return sortSidebarConversations(updated);
        });
    };

    useEffect(() => {
        const offSidebarUpdate = on("sidebar.preview.update", sidebarUpdate);

        const offModelShow = on("GroupModel.show", (group) => {
            setShowGroupModel(true);
        });
        const offGroupDeleted = on("group.deleted", ({ id, name }) => {
            setLocalConversations((oldConversations) => {
                return oldConversations.filter(
                    (c) => Number(c.id) !== Number(id),
                );
            });


            if (
                selectedSidebarConversations?.type === "group" &&
                Number(selectedSidebarConversations.id) == Number(id)
            ) {
                router.visit(route("dashboard"));
            }
            emit("toast.show", `Group ${name} Deleted`);
        });
        return () => {
            offSidebarUpdate();
            offModelShow();
            offGroupDeleted();
        };
    }, [on, selectedSidebarConversations]);

    return (
        <>
            <div className="flex h-full overflow-hidden">
                <Sidebar
                    filteredConversations={filteredConversations}
                    activeConversationKey={activeConversationKey}
                    isUserOnline={isUserOnline}
                    onSearch={onSearch}
                />
                {/* Chat Area */}
                <div
                    className={` ${activeConversationKey ? "flex" : "hidden md:flex"} flex-1 min-w-0 flex-col overflow-hidden  bg-slate-900`}
                >
                    {children}
                </div>

                {/* <GroupModal
                    show={showGroupModel}
                    onClose={() => setShowGroupModel(false)}
                /> */}
            </div>
        </>
    );
};

export default ChatLayout;
