const UserAvatar = ({
    userAvatar = null,
    userName = null,
    online = false,
    profile = false,
}) => {
    let onlineClass =
        online === true
            ? "avatar-online"
            : online === false
              ? "avatar-offline"
              : "";
    // console.log('online-',online,'user-',user.name);
    const sizeClass = profile ? " w-40 h-40 " : " w-8 h-8 ";

    return (
        <>
            {userAvatar && (
                <div className={`avatar ${onlineClass}`}>
                    <div
                        className={`rounded-full overflow-hidden ${sizeClass}`}
                    >
                        <img
                            src={userAvatar}
                            alt=""
                            className="w-full h-full object-cover"
                        />
                    </div>
                </div>
            )}
            {/* chat-image */}
            {!userAvatar && (
                <div className={`avatar avatar-placeholder ${onlineClass}`}>
                    <div
                        className={`rounded-full text-center bg-gray-400 text-gray-800 ${sizeClass}`}
                    >
                        <span className="text-xl">
                            {userName && userName.substring(0, 1)}
                        </span>
                    </div>
                </div>
            )}
        </>
    );
};

export default UserAvatar;
