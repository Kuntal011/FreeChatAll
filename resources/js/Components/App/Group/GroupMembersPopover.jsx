import {
    Popover,
    PopoverButton,
    PopoverPanel,
    Transition,
} from "@headlessui/react";
import { UsersIcon } from "@heroicons/react/24/solid";
import { Fragment } from "react";
import UserAvatar from "../User/UserAvatar";
import { Link, usePage } from "@inertiajs/react";
import GroupMembersPopoverOptions from "./GroupMembersPopoverOptions";

const GroupMembersPopover = ({
    groupMembers = [],
    authGroupContext = null,
}) => {
    const authUser = usePage().props.auth.user;

    return (
        <Popover className="relative">
            {({ open }) => (
                <>
                    <PopoverButton
                        className={`${open ? "text-gray-200 " : "text-gray-400 "} hover:text-gray-200`}
                    >
                        <UsersIcon className="w-5" />
                    </PopoverButton>
                    <Transition
                        as={Fragment}
                        enter="transition ease-out duration-200"
                        enterFrom="opacity-0 translate-y-1"
                        enterTo="opacity-100 translate-y-0"
                        leave="transition ease-in duration-150"
                        leaveFrom="opacity-100 translate-y-0"
                        leaveTo="opacity-0 translate-y-1"
                    >
                        <PopoverPanel className="absolute right-0 z-40 mt-3 w-[300px] px-4 sm:px-0">
                            <div className="shadow-lg ring-1 ring-black/5 bg-gray-800 overflow-visible rounded-lg">
                                <div className="bg-gray-800 py-2 max-h-[70dvh] overflow-y-auto rounded-lg">
                                    {groupMembers
                                        .filter(
                                            (member) =>
                                                member?.id !== authUser?.id,
                                        )
                                        .map((member) => (
                                            <div
                                                className="flex justify-between items-center hover:bg-black/30"
                                                key={member?.id}
                                            >
                                                <Link
                                                    href={route(
                                                        "chat.user",
                                                        member?.id,
                                                    )}
                                                    className="flex flex-1 items-center gap-2 py-2 px-3"
                                                >
                                                    <UserAvatar
                                                        userName={member?.name}
                                                        userAvatar={
                                                            member?.avatar_url
                                                        }
                                                    />

                                                    <div className="text-xs">
                                                        {member?.name}
                                                    </div>
                                                </Link>
                                                {authGroupContext?.role ===
                                                    "admin" && (
                                                    <GroupMembersPopoverOptions
                                                        groupMember={member}
                                                        authGroupContext={
                                                            authGroupContext
                                                        }
                                                    />
                                                )}
                                            </div>
                                        ))}
                                </div>
                            </div>
                        </PopoverPanel>
                    </Transition>
                </>
            )}
        </Popover>
    );
};

export default GroupMembersPopover;
