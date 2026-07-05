import { useState, useRef, useEffect, useCallback } from "react";
import MessageService from "@/services/MessageService";
import { useEventBus } from "@/EventBus";

const useMessageComposer = ({ conversation = null }) => {
    // 🌟 Safety guard: Do not mount input fields if no conversation target exists yet
    if (!conversation?.id) return null;

    const [newMessage, setNewMessage] = useState("");
    const [inputErrorMessage, setInputErrorMessage] = useState("");
    const [messageSending, setMessageSending] = useState(false);
    const [uploadProgress, setUploadProgress] = useState(0);
    const [chosenFiles, setChosenFiles] = useState([]);
    const { emit } = useEventBus();

    const createFormData = (message, files = chosenFiles) => {
        // create form data
        const formData = new FormData();
        // *set files .
        files.forEach((file) => {
            formData.append("attachments[]", file.file);
        });
        // set message
        formData.append("message", message);
        // !conversation id , type  group | user must needed for backend
        formData.append("room_type", conversation.type);
        formData.append("room_id", conversation.id);

        // !check if conversation type is user then add additional info of conversation_id needed
        if (conversation.type === "user" && conversation.conversation_id) {
            formData.append("conversation_id", conversation.conversation_id);
        }

        return formData;
    };

    const onFileChange = (ev) => {
        const files = Array.from(ev.target.files || []);
        if (files.length === 0) return;

        // Convert each File into an object containing:
        //  *file: the original File used when uploading to the server.
        // *url: a temporary Blob URL used to preview the file before upload.
        const uploadedFiles = files.map((file) => ({
            file,
            url: URL.createObjectURL(file),
        }));

        setChosenFiles((prevFiles) => [...prevFiles, ...uploadedFiles]);
        //*reset input value
        ev.target.value = "";
    };

    const removeChosenFile = (url) => {
        setChosenFiles((prevFiles) => {
            const fileToRemove = prevFiles.find((file) => file.url === url);

            if (fileToRemove) {
                URL.revokeObjectURL(fileToRemove.url);
            }

            return prevFiles.filter((file) => file.url !== url);
        });
    };

    const recordedAudioReady = (file, url) => {
        //* prepare audio file for uploade
        const fileData = {
            file: file,
            url: url,
        };
        setChosenFiles((prevFiles) => [...prevFiles, fileData]);
    };

    const showError = (message) => {
        //*set error message set a time out after three second
        setInputErrorMessage(message);
        setTimeout(() => {
            setInputErrorMessage("");
        }, 3000);
    };

    const onSendClick = async (message = newMessage, files = chosenFiles) => {
        //* prev message is sending return no new message will be send that time
        if (messageSending) return;
        //* no message and file uploaded return with set error to show
        if (message.trim() === "" && files.length === 0) {
            showError("Message cannot be empty Or Upload a file or image");
            return;
        }

        // * call createFormData
        const formData = createFormData(message, files);
        //* set sending process true
        setMessageSending(true);
        try {
            //* make post request through Messageservice
            const response = await MessageService.sendMessage(
                formData,
                (progress) => {
                    setUploadProgress(progress);
                    // console.time("Send Message in messagessevices");
                },
            );

            // handel response
            if (response?.success) {
                // await axios.post(...);

                // console.timeLog("Send Message", "Response received");
                const sidebarPreview = response?.data?.conversation;
                const messageData = response?.data?.data;
                // console.log("response", sidebarPreview);
                emit("sidebar.preview.update", {
                    sidebarPreview: sidebarPreview,
                });
                // ! emit message created event name - 'message.created.event'
                emit("message.created.event", {
                    message: messageData,
                    //! this is needed for identify selected conversation
                    // targetConversation: {
                    //     type: conversation.type,
                    //     id: conversation.id,
                    //     conversation_id: conversation?.conversation_id ?? null,
                    // },
                    // targetConversation: {
                    //     type: sidebarPreview.type,
                    //     id: sidebarPreview.id,
                    //     // conversation_id: sidebarPreview?.conversation_id ?? null,
                    // },
                });
                // setMessageSending(false);
                // setUploadProgress(0);
                setNewMessage("");
                setChosenFiles([]);
            } else {
                const errorMessage =
                    response?.error?.message ||
                    "An error occurred while sending the message.";
                showError(errorMessage);
            }
        } finally {
            // setNewMessage("");
            // setChosenFiles([]);
            setMessageSending(false);
            setUploadProgress(0);
        }
    };

    const onLikeClick = () => {
        onSendClick("👍", []);
    };

    return {
        newMessage,
        setNewMessage,

        inputErrorMessage,

        messageSending,
        uploadProgress,

        chosenFiles,
        setChosenFiles,
        removeChosenFile,

        onFileChange,
        recordedAudioReady,

        onSendClick,
        onLikeClick,
    };
};

export default useMessageComposer;
