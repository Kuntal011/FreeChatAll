import { Fragment, useEffect, useMemo, useState } from "react";
import {
    Dialog,
    DialogPanel,
    Transition,
    TransitionChild,
} from "@headlessui/react";

import {
    XMarkIcon,
    PaperClipIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
} from "@heroicons/react/24/solid";

import { isAudio, isImage, isPDF, isPreviewable, isVideo } from "@/helpers";

import CustomAudioPlayer from "@/Components/App/ChatWindow/CustomAudioPlayer";

const AttachmentPreviewModal = ({
    attachments = [],
    index = 0,
    show = false,
    onClose = () => {},
}) => {
    const [currentIndex, setCurrentIndex] = useState(index);

    useEffect(() => {
        setCurrentIndex(index);
    }, [index]);

    const previewableAttachments = useMemo(() => {
        return attachments.filter((att) => isPreviewable(att));
    }, [attachments]);

    const currentAttachment = useMemo(() => {
        return previewableAttachments?.[currentIndex];
    }, [previewableAttachments, currentIndex]);

    const close = () => {
        onClose();
    };

    const prev = () => {
        if (currentIndex <= 0) return;

        setCurrentIndex((prev) => prev - 1);
    };

    const next = () => {
        if (currentIndex >= previewableAttachments.length - 1) return;

        setCurrentIndex((prev) => prev + 1);
    };

    if (!currentAttachment) return null;

    // console.log("currentAttachment:", currentAttachment);
    // console.log("url:", currentAttachment.url);

    return (
        <Transition appear show={show} as={Fragment}>
            <Dialog as="div" className="relative z-50" onClose={close}>
                {/* BACKDROP */}
                <TransitionChild
                    as={Fragment}
                    enter="ease-out duration-300"
                    enterFrom="opacity-0"
                    enterTo="opacity-100"
                    leave="ease-in duration-200"
                    leaveFrom="opacity-100"
                    leaveTo="opacity-0"
                >
                    <div className="fixed inset-0 bg-black/80 z-40" />
                </TransitionChild>

                {/* MODAL */}
                <div className="fixed inset-0 z-50 flex items-center justify-center">
                    <TransitionChild
                        as={Fragment}
                        enter="ease-out duration-300"
                        enterFrom="opacity-0 scale-95"
                        enterTo="opacity-100 scale-100"
                        leave="ease-in duration-200"
                        leaveFrom="opacity-100 scale-100"
                        leaveTo="opacity-0 scale-95"
                    >
                        <DialogPanel className=" relative flex w-full h-full items-center justify-center  bg-slate-900 overflow-hidden">
                            {/* CLOSE BUTTON */}
                            <button
                                onClick={close}
                                className=" absolute top-4 right-4 z-50 w-10 h-10 rounded-full  bg-black/40  hover:bg-black/60 flex items-center justify-center  text-white transition
                                "
                            >
                                <XMarkIcon className="w-6 h-6" />
                            </button>

                            {/* PREV BUTTON */}
                            {currentIndex > 0 && (
                                <button
                                    onClick={prev}
                                    className=" absolute left-4 top-1/2 -translate-y-1/2 z-50 w-12 h-12 rounded-full  bg-black/40  hover:bg-black/60 flex items-center justify-center  text-white transition
                                    "
                                >
                                    <ChevronLeftIcon className="w-6 h-6" />
                                </button>
                            )}

                            {/* NEXT BUTTON */}
                            {currentIndex <
                                previewableAttachments.length - 1 && (
                                <button
                                    onClick={next}
                                    className=" absolute right-4 top-1/2 -translate-y-1/2 z-50 w-12 h-12 rounded-full  bg-black/40  hover:bg-black/60 flex items-center justify-center  text-white transition
                                    "
                                >
                                    <ChevronRightIcon className="w-6 h-6" />
                                </button>
                            )}

                            {/* CONTENT */}
                            <div className="flex items-center justify-center w-full h-full p-10">
                                {/* IMAGE */}
                                {isImage(currentAttachment) && (
                                    <img
                                        src={currentAttachment.url}
                                        alt={currentAttachment.name}
                                        className=" max-w-full max-h-full object-contain
                                        "
                                    />
                                )}

                                {/* VIDEO */}
                                {isVideo(currentAttachment) && (
                                    <video
                                        controls
                                        src={currentAttachment.url}
                                        className=" max-w-full max-h-full object-contain
                                        "
                                    />
                                )}

                                {/* AUDIO */}
                                {isAudio(currentAttachment) && (
                                    <div className="w-full max-w-2xl">
                                        <CustomAudioPlayer
                                            file={currentAttachment}
                                        />
                                    </div>
                                )}

                                {/* PDF */}
                                {isPDF(currentAttachment) && (
                                    <iframe
                                        src={currentAttachment.url}
                                        className="w-full h-full rounded-lg"
                                    />
                                )}

                                {/* NON PREVIEWABLE */}
                                {!isPreviewable(currentAttachment) && (
                                    <div
                                        className=" flex flex-col items-center justify-center  bg-gray-800 rounded-xl p-10  text-white
                                        "
                                    >
                                        <PaperClipIcon className="w-16 h-16 mb-4 text-gray-300" />

                                        <p className="break-all text-center">
                                            {currentAttachment.name}
                                        </p>
                                    </div>
                                )}
                            </div>
                        </DialogPanel>
                    </TransitionChild>
                </div>
            </Dialog>
        </Transition>
    );
};

export default AttachmentPreviewModal;
