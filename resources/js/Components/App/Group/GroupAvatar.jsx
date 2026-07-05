import { UsersIcon } from "@heroicons/react/24/solid";

const GroupAvatar = ({ groupName = null, groupAvatar = null }) => {
    return (
        <>
            {groupAvatar && (
                <div className={`avatar`}>
                    <div className={`rounded-full overflow-hidden w-8 h-8`}>
                        <img
                            src={groupAvatar}
                            alt=""
                            className="w-full h-full object-cover"
                        />
                    </div>
                </div>
            )}
            {!groupAvatar && (
                <div className={`avatar placeholder`}>
                    <div
                        className={`bg-gray-400 text-gray-800 rounded-full h-8 w-8 flex justify-center items-center`}
                    >
                        <span className="text-xl">
                            <UsersIcon className="w-4" />
                        </span>
                    </div>
                </div>
            )}
        </>
    );
};

export default GroupAvatar;
