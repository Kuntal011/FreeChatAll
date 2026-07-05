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
    TrashIcon,
} from "@heroicons/react/24/solid";
import axios from "axios";
import { Fragment } from "react";
import { useEventBus } from "@/EventBus";

const GroupOptionsDropdown = ({ conversation }) => {

    // console.log('groupoptionsdropdown', conversation);

    const { emit } = useEventBus();

    const onExitGroup = () => {
        // if (!conversation.is_user) return;

        // axios
        //     .post(route("user.changeRole", conversation.id))
        //     .then((res) => {
        //         emit("toast.show", res.data.message);
        //         console.log(res.data);
        //     })
        //     .catch((err) => {
        //         console.log(err);
        //     });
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
                        {({ active, close }) => (
                            <button
                                onClick={(e) => {
                                    e.preventDefault();
                                    e.stopPropagation();
                                    onExitGroup();
                                    close();
                                }}
                                className={`${
                                    active
                                        ? "bg-black/30 text-white"
                                        : "text-gray-100"
                                } group flex w-full items-center rounded-md px-3 py-2 text-sm focus:outline-none`}
                            >
                               <TrashIcon className="w-4 h-4 mr-2" />
                                        Exit Group
                            </button>
                        )}
                    </MenuItem>
                </MenuItems>
            </Transition>
        </Menu>
    );
};

export default GroupOptionsDropdown;
