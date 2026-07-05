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
import { Fragment } from "react";
import { useEventBus } from "@/EventBus";
import { usePage } from "@inertiajs/react";

const GroupMembersPopoverOptions = ({
    groupMember = null,
    authGroupContext = null,
}) => {
    const authUser = usePage().props.auth.user;

    // debugger;
    // const { emit } = useEventBus();

    // const changeUserRole = () => {
    //     if (!conversation.is_user) return;

    //     axios
    //         .post(route("user.changeRole", conversation.id))
    //         .then((res) => {
    //             emit("toast.show", res.data.message);
    //             console.log(res.data);
    //         })
    //         .catch((err) => {
    //             console.log(err);
    //         });
    // };

    const onGroupCanSendMessages= () => {
        // if (conversation?.type !== "group") return;

        const data = new FormData()

        data.append('group_id',authGroupContext?.group_id);
        data.append('group_member_id',groupMember?.id);

        axios
            .post(route("group.can-send-messages"),data)
            .then((res) => {
                // emit("toast.show", res.data.message);
                // emit("user.block-unblock", res.data.user);
                console.log(res.data);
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
                <MenuItems
                    anchor="bottom end"
                    className="mt-2 w-48 rounded-lg bg-gray-700 shadow-lg z-50 p-1 focus:outline-none"
                >
                    {/* Block / Unblock */}
                    {authGroupContext?.role === "admin" && (
                        <>
                            <MenuItem>
                                {({ focus, close }) => (
                                    <button
                                        onClick={(e) => {
                                            e.preventDefault();
                                            e.stopPropagation();
                                            onGroupCanSendMessages();
                                            close();
                                        }}
                                        className={`${
                                            focus
                                                ? "bg-black/30 text-white"
                                                : "text-gray-100"
                                        } group flex w-full items-center rounded-md px-3 py-2 text-sm focus:outline-none`}
                                    >
                                        {!!groupMember?.can_send_messages && (
                                            <>
                                                <LockClosedIcon className="w-4 h-4 mr-2" />
                                                Block Member
                                            </>
                                        )}
                                        {!groupMember?.can_send_messages && (
                                            <>
                                                <LockOpenIcon className="w-4 h-4 mr-2" />
                                                Unblock Member
                                            </>
                                        )}
                                    </button>
                                )}
                            </MenuItem>

                            <MenuItem>
                                {({ focus, close }) => (
                                    <button
                                        onClick={(e) => {
                                            e.preventDefault();
                                            e.stopPropagation();
                                            // changeUserRole();
                                            // close();
                                        }}
                                        className={`${
                                            focus
                                                ? "bg-black/30 text-white"
                                                : "text-gray-100"
                                        } group flex w-full items-center rounded-md px-3 py-2 text-sm focus:outline-none`}
                                    >
                                        {groupMember?.role === "admin" && (
                                            <>
                                                <UserIcon className="w-4 h-4 mr-2" />
                                                Make Regular Member
                                            </>
                                        )}
                                        {groupMember?.role === "member" && (
                                            <>
                                                <ShieldCheckIcon className="w-4 h-4 mr-2" />
                                                Make Group Admin
                                            </>
                                        )}
                                    </button>
                                )}
                            </MenuItem>
                        </>
                    )}
                </MenuItems>
            </Transition>
        </Menu>
    );
};

export default GroupMembersPopoverOptions;
