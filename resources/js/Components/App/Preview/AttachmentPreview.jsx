import React from "react";
import { isAudio, isImage, isPDF, isPreviewable, isVideo, formatBytes } from "@/helpers";
import { PaperClipIcon, VideoCameraIcon } from "@heroicons/react/24/solid";

const AttachmentPreview = ({ file }) => {

    const { name, size, mime } = file.file;

    return (
        <div className="w-full flex items-center gap-2 p-2 rounded-md bg-gray-800 text-gray-100">

            <div className="w-full min-w-0">

                {/* PDF */}
                {isPDF(file.file) && (
                    <div className="flex items-center gap-3 w-full min-w-0">

                        <div className="w-10 h-10 shrink-0 flex items-center justify-center bg-red-500/20 text-red-400 rounded">
                            <img
                                src="/img/pdf.png"
                                alt="PDF"
                                className="w-6 h-6 object-contain"
                            />
                        </div>

                        <div className="flex flex-col flex-1 min-w-0 overflow-hidden">

                            <div className="truncate text-sm font-medium">
                                {name}
                            </div>

                            <div className="text-xs text-gray-400">
                                {formatBytes(size)}
                            </div>

                        </div>
                    </div>
                )}
                {/* VIDEO */}
                {isVideo(file.file) && (
                    <div className="flex items-center gap-3 w-full min-w-0">

                        <div className="w-10 h-10 shrink-0 flex items-center justify-center bg-purple-500/20 text-purple-400 rounded">
                            <VideoCameraIcon className="w-6 h-6" />
                        </div>

                        <div className="flex flex-col flex-1 min-w-0 overflow-hidden">

                            <div className="truncate text-sm font-medium">
                                {name}
                            </div>

                            <div className="text-xs text-gray-400">
                                {formatBytes(size)}
                            </div>

                        </div>
                    </div>
                )}

                {!isPreviewable(file.file) && !isPDF(file.file) && !isVideo(file.file) && (
                    <div className="flex items-center gap-3 w-full min-w-0">

                        <div className="w-10 h-10 shrink-0 flex items-center justify-center bg-gray-300 text-gray-600 rounded">
                            <PaperClipIcon className="w-6 h-6" />
                        </div>

                        <div className="flex flex-col flex-1 min-w-0 overflow-hidden">

                            {/* FILE NAME */}
                            <div className="truncate text-sm font-medium">
                                {name}
                            </div>

                            {/* FILE SIZE */}
                            <div className="text-xs text-gray-400">
                                {formatBytes(size)}
                            </div>

                        </div>
                    </div>
                )}
            </div>
        </div>
    );
}

export default AttachmentPreview;
