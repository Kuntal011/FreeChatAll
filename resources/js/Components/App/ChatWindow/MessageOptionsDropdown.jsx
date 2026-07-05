import {
    Menu,
    MenuItems,
    Transition,
    MenuButton,
    MenuItem,
} from "@headlessui/react";
import { TrashIcon } from "@heroicons/react/24/solid";
import { ShieldCheckIcon } from "@heroicons/react/24/solid";
import { UserIcon } from "@heroicons/react/24/solid";
import { EllipsisVerticalIcon } from "@heroicons/react/24/solid";
import axios from "axios";
import button from "daisyui/components/button";
import { Fragment } from "react";
import { useEventBus } from "@/EventBus";

const MessageOptionsDropdown = ({ message }) => {
    // const changeUserRole = () => {
    //     if (!conversation.is_user) {
    //         return;
    //     }

    //     axios
    //         .post(route('UserIcon.changeRole', conversation.id))
    //         .then((res) => {
    //             console.log(res.data)
    //         })
    //         .catch((err) => {
    //             console.log(err)
    //         });
    // }
    // const onBlockUser = () => {
    //     if (!conversation.is_user) {
    //         return;
    //     }

    //     axios
    //         .post(route('UserIcon.blockUnblock', conversation.id))
    //         .then((res) => {
    //             console.log(res.data)
    //         })
    //         .catch((err) => {
    //             console.log(err)
    //         });
    // }

    const { emit } = useEventBus();

    const onMessageDelete = () => {
        console.log("message delete");

        axios
            .delete(route("message.destroy", message.id))
            .then((res) => {
                const conversation = res?.data?.conversation;
                console.log("respons data", res?.data);
                
                console.log('emit message delete  update')
                emit("message.deleted.event", { message });
                console.log('emit preview update on delete ')
                emit("sidebar.preview.update", {
                    sidebarPreview: conversation,
                });
            })
            .catch((err) => {
                console.error(err);
            });
    };

    return (
        <>
            <div className="absolute right-full text-gray-100 top-1/2 -translate-y-1/2 z-10">
                <Menu as="div" className={`relative inline-block text-left`}>
                    <div>
                        <MenuButton
                            className={`flex justify-center items-center w-8 text-left rounded-full hover:bg-black/40 focus:outline-none`}
                        >
                            <EllipsisVerticalIcon className={`h-5 w-5`} />
                        </MenuButton>
                    </div>
                    <Transition
                        as={Fragment}
                        enter="transition ease-out duration-100"
                        enterFrom="transform opacity-0 scale-95"
                        enterTo="transform opacity-100 scale-100"
                        leave="transition ease-in duration-75"
                        leaveFrom="transition opacity-100 scale-100"
                    >
                        <MenuItems
                            className={`absolute focus:outline-none right-0 mt-2 w-48 rounded-full bg-gray-800 shadow-lg z-50`}
                        >
                            <div className="px-1 py-1">
                                <MenuItem>
                                    {({ focus }) => (
                                        <button
                                            onClick={onMessageDelete}
                                            className={`${
                                                focus
                                                    ? "bg-black/30 text-white"
                                                    : "text-gray-100"
                                            } group flex w-full items-center rounded-md px-2 py-2 text-sm`}
                                        >
                                            <TrashIcon className="w-4 h-4 mr-2" />
                                            Delete Message
                                        </button>
                                    )}
                                </MenuItem>
                            </div>
                        </MenuItems>
                    </Transition>
                </Menu>
            </div>
        </>
    );
};

export default MessageOptionsDropdown;
