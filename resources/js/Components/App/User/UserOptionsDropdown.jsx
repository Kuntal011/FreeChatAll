import {
    Menu,
    MenuItems,
    MenuButton,
    MenuItem,
    Transition,
} from "@headlessui/react";
import {
    LockOpenIcon,
    ShieldCheckIcon,
    UserIcon,
    EllipsisVerticalIcon,
    LockClosedIcon,
} from "@heroicons/react/24/solid";
import axios from "axios";
import { Fragment, useEffect, useState } from "react";
import { useEventBus } from "@/EventBus";
import button from "daisyui/components/button";

const UserOptionsDropdown = ({ conversation }) => {
    // debugger;
    const { emit } = useEventBus();

    const [blockedByMeAt, setBlockedByMeAt] = useState("");

    useEffect(() => {
        if (!conversation) return;
        setBlockedByMeAt(
            conversation?.peer_context?.is_blocked_by_me_at || null,
        );
        console.log(blockedByMeAt);
    }, [conversation?.id, conversation?.type]);

    const onBlockUser = () => {
        if (!conversation && conversation?.type !== "user") return;

        const formData = new FormData();

        formData.append("blocked_id", conversation?.id);
        formData.append("conversation_id", conversation?.conversation_id);

        axios
            .post(route("user.blockUnblock"), formData)
            .then((res) => {
                const blockedAt = res?.data?.data?.is_blocked_by_me_at;
                const status = res?.data?.data;
                // console.log('in response ',blockedAt);
                setBlockedByMeAt(blockedAt);
                // emit("toast.show", res.data.message);
                // emit("user.block-unblock.event", { blocked_By_Me_At: blockedAt });
                emit("user.block-unblock.event", { status: status });
            })
            .catch((err) => {
                console.log(err);
            });
    };

    return (
        <Menu as="div" className="relative inline-block text-left">
            <MenuButton
                className="flex justify-center items-center w-8 rounded-full focus:outline-none"
                onClick={(e) => {
                    e.preventDefault();
                    e.stopPropagation();
                }}
            >
                <EllipsisVerticalIcon className="h-5 w-5" />
            </MenuButton>

            <Transition
                as={Fragment}
                enter="transition ease-out duration-100"
                enterFrom="transform opacity-0 scale-95"
                enterTo="transform opacity-100 scale-100"
                leave="transition ease-in duration-75"
                leaveFrom="transform opacity-100 scale-100"
                leaveTo="transform opacity-0 scale-95"
            >
                <MenuItems className="absolute right-0 mt-2 w-48 rounded-lg bg-gray-800 shadow-lg z-50 p-1 focus:outline-none">
                    {/* Block / Unblock */}
                    <MenuItem>
                        {({ focus, close }) => (
                            <button
                                onClick={(e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    onBlockUser();
                                    close();
                                }}
                                className={`${
                                    focus
                                        ? "bg-black/30 text-white"
                                        : "text-gray-100"
                                } group flex w-full items-center rounded-md px-3 py-2 text-sm focus:outline-none`}
                            >
                                {blockedByMeAt !== null && (
                                    <>
                                        <LockOpenIcon className="w-4 h-4 mr-2" />
                                        Unblock User
                                    </>
                                )}
                                {blockedByMeAt == null && (
                                    <>
                                        <LockClosedIcon className="w-4 h-4 mr-2" />
                                        Block User
                                    </>
                                )}

                                {/* {conversation.blocked_at
                                    ? "Unblock User"
                                    : "Block User"} */}
                            </button>
                        )}
                    </MenuItem>

                    {/* Change Role */}
                    {/* <MenuItem>
                        {({ active, close }) => (
                            <button
                                onClick={(e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    changeUserRole();
                                    close();
                                }}
                                className={`${
                                    active
                                        ? "bg-black/30 text-white"
                                        : "text-gray-100"
                                } group flex w-full items-center rounded-md px-3 py-2 text-sm focus:outline-none`}
                            >
                                {conversation.is_admin ? (
                                    <>
                                        <UserIcon className="w-4 h-4 mr-2" />
                                        Make Regular User
                                    </>
                                ) : (
                                    <>
                                        <ShieldCheckIcon className="w-4 h-4 mr-2" />
                                        Make Admin
                                    </>
                                )}
                            </button>
                        )}
                    </MenuItem> */}
                </MenuItems>
            </Transition>
        </Menu>

        // <button
        //  onClick={onBlockUser}
        //  className="size-3 bg-white"
        // >
        //   click
        // </button>
    );
};

export default UserOptionsDropdown;
