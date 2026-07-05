import React from "react";
import { PaperClipIcon, ArrowDownTrayIcon, PlayCircleIcon } from "@heroicons/react/24/solid";
import { isAudio, isImage, isPDF, isPreviewable, isVideo } from "@/helpers";

const MessageAttachments = ({ attachments = [], attachmentClick }) => {

    // if (!attachments || attachments.length === 0) return null;  

    // console.log(attachments);

    return (attachments.length > 0 && (
        <div className="mt-2 flex flex-wrap justify-end gap-1">
            {attachments.map((attachment, ind) => (
                <div
                    onClick={() => {
                        // console.log("Clicked attachments:", attachments);
                        attachmentClick([...attachments], ind);
                    }}
                    key={attachment.id}
                    className={`group flex flex-col items-center cursor-pointer justify-center relative overflow-hidden ${isAudio(attachment)
                        ? "w-80"
                        : !isPreviewable(attachment)
                            ? "w-56 min-h-32 bg-gray-100"
                            : "w-32 aspect-square bg-blue-100"
                        }`}
                >
                    {!isAudio(attachment) && (
                        <a
                            onClick={(ev) => { ev.stopPropagation() }}
                            download
                            href={attachment.url}
                            className="absolute z-20 bg-slate-500  top-0 right-0 opacity-100 group-hover:opacity-100 transition-all size-8 flex items-center justify-center text-gray-100 rounded cursor-pointer hover:bg-gray-800"
                        >
                            <ArrowDownTrayIcon className="w-5 h-5" />
                        </a>
                    )}
                    {isImage(attachment) && (
                        <img src={attachment.url} alt={attachment.name} className="w-full h-full object-cover" />
                        // {console.log(attachment.url)}
                    )}
                    {isVideo(attachment) && (
                        <div className="w-full h-full flex items-center justify-center bg-black relative">
                            <PlayCircleIcon className="w-12 h-12 text-white absolute z-20" />

                            <div className="absolute inset-0 bg-black/40">
                                {/* absolute inset-0 w-full h-full top-0 left-0 bg-black opacity-50 */}
                            </div>
                            <video src={attachment.url} className="w-full h-full object-cover" />
                        </div>
                    )}
                    {isAudio(attachment) && (
                        <div className="relative w-full flex justify-normal items-center">
                            <audio controls className="w-full"
                                src={attachment.url}
                            >
                            </audio>
                        </div>
                    )}
                    {/* {isPDF(attachment) && (
                        <div className="w-full h-full flex items-center justify-center bg-red-100 relative">
                            <div className="absolute inset-0 w-full h-full top-0 left-0 bg-red-200 opacity-50">
                                <iframe
                                    src={attachment.url}
                                    // title={attachment.name}
                                    className="w-full h-full object-cover"
                                />
                            </div>
                        </div>
                    )} */}
                    {isPDF(attachment) && (
                        <div className="w-full h-full bg-red-100 relative flex items-center justify-center">

                            <iframe
                                src={attachment.url}
                                className="w-full h-full"
                            />

                        </div>
                    )}
                    {/* {!isPreviewable(attachment) && (
                        <a
                            onClick={(ev) => { ev.stopPropagation() }}
                            download
                            href={attachment.url}
                            className="absolute z-20  top-0 right-0 opacity-100 group-hover:opacity-100 transition-all size-8 flex items-center justify-center text-gray-100 rounded cursor-pointer hover:bg-gray-800"
                        >
                            <PaperClipIcon className="w-5 h-5" />
                            <small>{attachment.name}</small>
                        </a>
                    )} */}
                    {!isPreviewable(attachment) && (
                        <a
                            onClick={(ev) => ev.stopPropagation()}
                            download
                            href={attachment.url}
                            className="w-full h-full bg-gray-100 flex flex-col items-center justify-center p-3 text-gray-800"
                        >
                            <PaperClipIcon className="w-10 h-10 mb-2" />

                            <small className="text-center break-all">
                                {attachment.name}
                            </small>
                        </a>
                    )}
                </div>
            ))}
        </div>
    )

    );
}

export default MessageAttachments;
