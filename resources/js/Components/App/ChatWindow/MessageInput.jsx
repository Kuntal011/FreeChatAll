// import { useState } from "react";
import {
    PaperClipIcon,
    PhotoIcon,
    FaceSmileIcon,
    HandThumbUpIcon,
    PaperAirplaneIcon,
    XMarkIcon,
} from "@heroicons/react/24/solid";

import NewMessageInput from "./NewMessageInput";
import EmojiPicker from "emoji-picker-react";
import { Popover, PopoverButton, PopoverPanel } from "@headlessui/react";
// import axios from "axios";
import AttachmentPreview from "../Preview/AttachmentPreview";
import { isImage, isAudio, isVideo } from "@/helpers";
import CustomAudioPlayer from "./CustomAudioPlayer";
import AudioRecorder from "./AudioRecorder";
// import { useEventBus } from "@/EventBus";
import useMessageComposer from "@/Hooks/useMessageComposer";
import { useEffect, useState } from "react";
import { useEventBus } from "@/EventBus";

const MessageInput = ({ conversation = null }) => {
    // ! Safety guard: Do not mount input fields if no conversation target exists yet
    if (!conversation?.id) return null;

    const {
        newMessage,
        setNewMessage,
        inputErrorMessage,
        messageSending,
        uploadProgress,
        setChosenFiles,
        chosenFiles,
        removeChosenFile,
        onFileChange,
        recordedAudioReady,
        onSendClick,
        onLikeClick,
    } = useMessageComposer({
        conversation: conversation,
    });
    // ! for user 
    const [blockedByMeAt, setBlockedByMeAt] = useState(null);
    const [amIBlockedAt, setAmIBlockedAt] = useState(null);

    // !for group
    const [canSendMessages,setCanSendMessages] = useState(true);
    const { on } = useEventBus();

    // console.log(conversation)

    useEffect(() => {
        if (conversation?.type !== "user") return;
        setBlockedByMeAt(conversation?.peer_context?.is_blocked_by_me_at ?? null);
        setAmIBlockedAt(conversation?.peer_context?.am_i_blocked_at ?? null);
    }, [
        conversation?.peer_context?.is_blocked_by_me_at,
        conversation?.peer_context?.am_i_blocked_at,
    ]);

    useEffect(() => {
        if (conversation?.type !== "user") return;
        const offBlockUnblock = on("user.block-unblock.event", ({ status }) => {
            setBlockedByMeAt(status?.is_blocked_by_me_at);
            setAmIBlockedAt(status?.am_i_blocked_at);
        });

        return offBlockUnblock;
    }, [on, blockedByMeAt, amIBlockedAt]);

    


    return (
        <>
            {conversation?.type === "group"  && (
                <div className="border-t border-slate-700 py-3 px-2 flex flex-col gap-3">
                    {/* ================= PREVIEW ================= */}
                    {chosenFiles.length > 0 && (
                        <div className="flex flex-wrap gap-1">
                            {chosenFiles.map((file) => (
                                <div
                                    key={file.url}
                                    className={`relative flex justify-between cursor-pointer ${
                                        !isImage(file.file) ? "w-[240px]" : ""
                                    }`}
                                >
                                    {/* IMAGE */}
                                    {isImage(file.file) && (
                                        <img
                                            src={file.url}
                                            alt={file.file.name}
                                            className="w-16 h-16 object-cover rounded"
                                        />
                                    )}

                                    {/* VIDEO (🌟 Restored and active) */}
                                    {isVideo(file.file) && (
                                        <video
                                            src={file.url}
                                            className="w-16 h-16 object-cover rounded bg-black"
                                        />
                                    )}

                                    {/* AUDIO */}
                                    {isAudio(file.file) && (
                                        <CustomAudioPlayer
                                            file={file}
                                            showVolume={false}
                                        />
                                    )}

                                    {/* OTHER FILE */}
                                    {!isImage(file.file) &&
                                        !isVideo(file.file) &&
                                        !isAudio(file.file) && (
                                            <AttachmentPreview file={file} />
                                        )}

                                    {/* REMOVE BUTTON */}
                                    <button
                                        onClick={() =>
                                            removeChosenFile(file.url)
                                        }
                                        className="absolute size-6 -top-2 -right-2 bg-gray-700 text-white rounded-full p-1 hover:bg-gray-600 z-10 flex items-center justify-center"
                                    >
                                        <XMarkIcon className="w-4 h-4" />
                                    </button>
                                </div>
                            ))}
                        </div>
                    )}

                    {/* ================= PROGRESS ================= */}
                    {!!uploadProgress && chosenFiles.length > 0 && (
                        <progress
                            className="w-full h-2 bg-gray-700 rounded-full"
                            value={uploadProgress}
                            max="100"
                        />
                    )}

                    {/* ================= ERROR ================= */}
                    {inputErrorMessage && (
                        <div className="text-red-500 text-sm">
                            {inputErrorMessage}
                        </div>
                    )}

                    {/* ================= DESKTOP LAYOUT ==================== */}
                    <div className="hidden md:flex items-center gap-2">
                        {/* LEFT ICONS */}
                        <div className="flex items-center gap-2 z-20">
                            <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                <PaperClipIcon className="w-6 h-6" />
                                <input
                                    type="file"
                                    multiple
                                    onChange={onFileChange}
                                    className="absolute inset-0 opacity-0 cursor-pointer"
                                />
                            </button>

                            <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                <PhotoIcon className="w-6 h-6" />
                                <input
                                    type="file"
                                    accept="image/*,video/*"
                                    multiple
                                    onChange={onFileChange}
                                    className="absolute inset-0 opacity-0 cursor-pointer"
                                />
                            </button>
                            <AudioRecorder fileReady={recordedAudioReady} />
                        </div>

                        {/* INPUT */}
                        <div className="flex-1 flex items-end">
                            <NewMessageInput
                                value={newMessage}
                                onSend={onSendClick}
                                onChange={(ev) =>
                                    setNewMessage(ev.target.value)
                                }
                            />

                            <button
                                className={`btn text-info-content shadow-none border-0 rounded-l-none rounded-r-xl h-[50px] min-h-[50px] w-[100px] shrink-0 flex items-center justify-center transition-all duration-300 font-bold
                                ${
                                    messageSending
                                        ? "!bg-gray-600 opacity-70 cursor-not-allowed"
                                        : "!bg-info hover:!bg-info/90 cursor-pointer"
                                }`}
                                onClick={() => onSendClick()}
                                disabled={messageSending}
                            >
                                <PaperAirplaneIcon className="w-5 h-5 mr-1" />
                                Send
                            </button>
                        </div>

                        {/* RIGHT ICONS */}
                        <div className="flex items-center justify-center gap-2 z-20">
                            <Popover className="relative">
                                <PopoverButton className="text-gray-400 flex items-center hover:text-gray-300 cursor-pointer">
                                    <FaceSmileIcon className="w-6 h-6" />
                                </PopoverButton>

                                <PopoverPanel className="absolute right-0 bottom-full mt-2 z-10">
                                    <EmojiPicker
                                        theme="dark"
                                        onEmojiClick={(emojiData) => {
                                            setNewMessage(
                                                (prev) =>
                                                    prev + emojiData.emoji,
                                            );
                                        }}
                                    />
                                </PopoverPanel>
                            </Popover>

                            <button
                                className="text-gray-400 hover:text-gray-300 cursor-pointer"
                                onClick={onLikeClick}
                            >
                                <HandThumbUpIcon className="w-6 h-6" />
                            </button>
                        </div>
                    </div>

                    {/* ================= MOBILE/TABLET ===================== */}
                    <div className="flex flex-col gap-2 md:hidden">
                        {/* ICON ROW */}
                        <div className="flex items-center justify-between z-20">
                            {/* LEFT ICONS */}
                            <div className="flex items-center gap-2">
                                <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                    <PaperClipIcon className="w-6 h-6" />
                                    <input
                                        type="file"
                                        multiple
                                        onChange={onFileChange}
                                        className="absolute inset-0 opacity-0 cursor-pointer"
                                    />
                                </button>

                                <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                    <PhotoIcon className="w-6 h-6" />
                                    <input
                                        type="file"
                                        accept="image/*,video/*"
                                        multiple
                                        onChange={onFileChange}
                                        className="absolute inset-0 opacity-0 cursor-pointer"
                                    />
                                </button>
                                <AudioRecorder fileReady={recordedAudioReady} />
                            </div>

                            {/* RIGHT ICONS */}
                            <div className="flex items-center justify-center gap-2 z-20">
                                <Popover className="relative">
                                    <PopoverButton className="text-gray-400 flex items-center hover:text-gray-300 cursor-pointer">
                                        <FaceSmileIcon className="w-6 h-6" />
                                    </PopoverButton>

                                    <PopoverPanel className="absolute right-0 bottom-full mt-2 z-10">
                                        <EmojiPicker
                                            theme="dark"
                                            onEmojiClick={(emojiData) => {
                                                setNewMessage(
                                                    (prev) =>
                                                        prev + emojiData.emoji,
                                                );
                                            }}
                                        />
                                    </PopoverPanel>
                                </Popover>

                                <button
                                    className="text-gray-400 hover:text-gray-300 cursor-pointer"
                                    onClick={onLikeClick}
                                >
                                    <HandThumbUpIcon className="w-6 h-6" />
                                </button>
                            </div>
                        </div>

                        {/* INPUT ROW */}
                        <div className="flex items-end">
                            <NewMessageInput
                                value={newMessage}
                                onSend={onSendClick}
                                onChange={(ev) =>
                                    setNewMessage(ev.target.value)
                                }
                            />

                            <button
                                className={`btn text-info-content shadow-none border-0 rounded-l-none rounded-r-xl h-[50px] min-h-[50px] w-[70px] shrink-0 flex items-center justify-center transition-all duration-300 font-bold
                              ${
                                  messageSending
                                      ? "!bg-gray-600 opacity-70 cursor-not-allowed"
                                      : "!bg-info hover:!bg-info/90 cursor-pointer"
                              }`}
                                onClick={() => onSendClick()}
                                disabled={messageSending}
                            >
                                <PaperAirplaneIcon className="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>
            )}
            {conversation?.type === "user" && (
                <>
                    {blockedByMeAt === null && amIBlockedAt == null && (
                        <div className="border-t border-slate-700 py-3 px-2 flex flex-col gap-3">
                            {/* ================= PREVIEW ================= */}
                            {chosenFiles.length > 0 && (
                                <div className="flex flex-wrap gap-1">
                                    {chosenFiles.map((file) => (
                                        <div
                                            key={file.url}
                                            className={`relative flex justify-between cursor-pointer ${
                                                !isImage(file.file)
                                                    ? "w-[240px]"
                                                    : ""
                                            }`}
                                        >
                                            {/* IMAGE */}
                                            {isImage(file.file) && (
                                                <img
                                                    src={file.url}
                                                    alt={file.file.name}
                                                    className="w-16 h-16 object-cover rounded"
                                                />
                                            )}

                                            {/* VIDEO (🌟 Restored and active) */}
                                            {isVideo(file.file) && (
                                                <video
                                                    src={file.url}
                                                    className="w-16 h-16 object-cover rounded bg-black"
                                                />
                                            )}

                                            {/* AUDIO */}
                                            {isAudio(file.file) && (
                                                <CustomAudioPlayer
                                                    file={file}
                                                    showVolume={false}
                                                />
                                            )}

                                            {/* OTHER FILE */}
                                            {!isImage(file.file) &&
                                                !isVideo(file.file) &&
                                                !isAudio(file.file) && (
                                                    <AttachmentPreview
                                                        file={file}
                                                    />
                                                )}

                                            {/* REMOVE BUTTON */}
                                            <button
                                                onClick={() =>
                                                    removeChosenFile(file.url)
                                                }
                                                className="absolute size-6 -top-2 -right-2 bg-gray-700 text-white rounded-full p-1 hover:bg-gray-600 z-10 flex items-center justify-center"
                                            >
                                                <XMarkIcon className="w-4 h-4" />
                                            </button>
                                        </div>
                                    ))}
                                </div>
                            )}

                            {/* ================= PROGRESS ================= */}
                            {!!uploadProgress && chosenFiles.length > 0 && (
                                <progress
                                    className="w-full h-2 bg-gray-700 rounded-full"
                                    value={uploadProgress}
                                    max="100"
                                />
                            )}

                            {/* ================= ERROR ================= */}
                            {inputErrorMessage && (
                                <div className="text-red-500 text-sm">
                                    {inputErrorMessage}
                                </div>
                            )}

                            {/* ================= DESKTOP LAYOUT ==================== */}
                            <div className="hidden md:flex items-center gap-2">
                                {/* LEFT ICONS */}
                                <div className="flex items-center gap-2 z-20">
                                    <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                        <PaperClipIcon className="w-6 h-6" />
                                        <input
                                            type="file"
                                            multiple
                                            onChange={onFileChange}
                                            className="absolute inset-0 opacity-0 cursor-pointer"
                                        />
                                    </button>

                                    <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                        <PhotoIcon className="w-6 h-6" />
                                        <input
                                            type="file"
                                            accept="image/*,video/*"
                                            multiple
                                            onChange={onFileChange}
                                            className="absolute inset-0 opacity-0 cursor-pointer"
                                        />
                                    </button>
                                    <AudioRecorder
                                        fileReady={recordedAudioReady}
                                    />
                                </div>

                                {/* INPUT */}
                                <div className="flex-1 flex items-end">
                                    <NewMessageInput
                                        value={newMessage}
                                        onSend={onSendClick}
                                        onChange={(ev) =>
                                            setNewMessage(ev.target.value)
                                        }
                                    />

                                    <button
                                        className={`btn text-info-content shadow-none border-0 rounded-l-none rounded-r-xl h-[50px] min-h-[50px] w-[100px] shrink-0 flex items-center justify-center transition-all duration-300 font-bold
                                    ${
                                        messageSending
                                            ? "!bg-gray-600 opacity-70 cursor-not-allowed"
                                            : "!bg-info hover:!bg-info/90 cursor-pointer"
                                    }`}
                                        onClick={() => onSendClick()}
                                        disabled={messageSending}
                                    >
                                        <PaperAirplaneIcon className="w-5 h-5 mr-1" />
                                        Send
                                    </button>
                                </div>

                                {/* RIGHT ICONS */}
                                <div className="flex items-center justify-center gap-2 z-20">
                                    <Popover className="relative">
                                        <PopoverButton className="text-gray-400 flex items-center hover:text-gray-300 cursor-pointer">
                                            <FaceSmileIcon className="w-6 h-6" />
                                        </PopoverButton>

                                        <PopoverPanel className="absolute right-0 bottom-full mt-2 z-10">
                                            <EmojiPicker
                                                theme="dark"
                                                onEmojiClick={(emojiData) => {
                                                    setNewMessage(
                                                        (prev) =>
                                                            prev +
                                                            emojiData.emoji,
                                                    );
                                                }}
                                            />
                                        </PopoverPanel>
                                    </Popover>

                                    <button
                                        className="text-gray-400 hover:text-gray-300 cursor-pointer"
                                        onClick={onLikeClick}
                                    >
                                        <HandThumbUpIcon className="w-6 h-6" />
                                    </button>
                                </div>
                            </div>

                            {/* ================= MOBILE/TABLET ===================== */}
                            <div className="flex flex-col gap-2 md:hidden">
                                {/* ICON ROW */}
                                <div className="flex items-center justify-between z-20">
                                    {/* LEFT ICONS */}
                                    <div className="flex items-center gap-2">
                                        <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                            <PaperClipIcon className="w-6 h-6" />
                                            <input
                                                type="file"
                                                multiple
                                                onChange={onFileChange}
                                                className="absolute inset-0 opacity-0 cursor-pointer"
                                            />
                                        </button>

                                        <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer">
                                            <PhotoIcon className="w-6 h-6" />
                                            <input
                                                type="file"
                                                accept="image/*,video/*"
                                                multiple
                                                onChange={onFileChange}
                                                className="absolute inset-0 opacity-0 cursor-pointer"
                                            />
                                        </button>
                                        <AudioRecorder
                                            fileReady={recordedAudioReady}
                                        />
                                    </div>

                                    {/* RIGHT ICONS */}
                                    <div className="flex items-center justify-center gap-2 z-20">
                                        <Popover className="relative">
                                            <PopoverButton className="text-gray-400 flex items-center hover:text-gray-300 cursor-pointer">
                                                <FaceSmileIcon className="w-6 h-6" />
                                            </PopoverButton>

                                            <PopoverPanel className="absolute right-0 bottom-full mt-2 z-10">
                                                <EmojiPicker
                                                    theme="dark"
                                                    onEmojiClick={(
                                                        emojiData,
                                                    ) => {
                                                        setNewMessage(
                                                            (prev) =>
                                                                prev +
                                                                emojiData.emoji,
                                                        );
                                                    }}
                                                />
                                            </PopoverPanel>
                                        </Popover>

                                        <button
                                            className="text-gray-400 hover:text-gray-300 cursor-pointer"
                                            onClick={onLikeClick}
                                        >
                                            <HandThumbUpIcon className="w-6 h-6" />
                                        </button>
                                    </div>
                                </div>

                                {/* INPUT ROW */}
                                <div className="flex items-end">
                                    <NewMessageInput
                                        value={newMessage}
                                        onSend={onSendClick}
                                        onChange={(ev) =>
                                            setNewMessage(ev.target.value)
                                        }
                                    />

                                    <button
                                        className={`btn text-info-content shadow-none border-0 rounded-l-none rounded-r-xl h-[50px] min-h-[50px] w-[70px] shrink-0 flex items-center justify-center transition-all duration-300 font-bold
                                  ${
                                      messageSending
                                          ? "!bg-gray-600 opacity-70 cursor-not-allowed"
                                          : "!bg-info hover:!bg-info/90 cursor-pointer"
                                  }`}
                                        onClick={() => onSendClick()}
                                        disabled={messageSending}
                                    >
                                        <PaperAirplaneIcon className="w-5 h-5" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    )}
                    {blockedByMeAt !== null && (
                        <div className="border-t border-slate-700 py-3 px-2 flex justify-center items-center text-gray-100">
                            You Blocked {conversation?.name} at{" "}
                            {new Date(blockedByMeAt).toLocaleString()}
                        </div>
                    )}
                    {amIBlockedAt !== null && (
                        <div className="border-t border-slate-700 py-3 px-2 flex justify-center items-center text-gray-100">
                            You are Blocked by {conversation?.name} at{" "}
                            {new Date(amIBlockedAt).toLocaleString()}
                        </div>
                    )}
                </>
            )}
        </>
    );
};

export default MessageInput;
