
import { useEffect, useRef, useState } from "react";
import { PauseCircleIcon, PlayCircleIcon, MicrophoneIcon, StopCircleIcon } from "@heroicons/react/24/solid";

const AudioRecorder = ({ fileReady }) => {
    const [mediaRecorder, setMediaRecorder] = useState(null);
    const [recording, setRecording] = useState(false);
    const onMicrophoneClick = async () => {
        if (recording) {
            setRecording(false);
            if (mediaRecorder) {
                mediaRecorder.stop();
                setMediaRecorder(null);
            }
            return;
        }
        setRecording(true);
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            const newMediaRecorder = new MediaRecorder(stream);
            // setMediaRecorder(recorder);
            const audioChunks = [];

            newMediaRecorder.addEventListener("dataavailable", event => {
                audioChunks.push(event.data);
            });

            newMediaRecorder.addEventListener("stop", () => {
                const audioBlob = new Blob(audioChunks, { type: 'audio/ogg; codecs=opus' });
                let audioFile = new File([audioBlob], 'recorded_audio.ogg', {
                    type: 'audio/ogg; codecs=opus',
                })
                const audioUrl = URL.createObjectURL(audioFile);
                fileReady(audioFile, audioUrl);
            });

            newMediaRecorder.start();
            setMediaRecorder(newMediaRecorder);

        } catch(error){
            setRecording(false);
            console.error('error access mic',error)
        }
    }

    // const [mediaRecorder, setMediaRecorder] = useState(null);
    // const [recording, setRecording] = useState(false);

    // const onMicrophoneClick = async () => {

    //     // STOP RECORDING
    //     if (recording) {

    //         setRecording(false);

    //         if (mediaRecorder) {
    //             mediaRecorder.stop();

    //             // STOP MIC ACCESS
    //             mediaRecorder.stream.getTracks().forEach(track => {
    //                 track.stop();
    //             });

    //             setMediaRecorder(null);
    //         }

    //         return;
    //     }

    //     // START RECORDING
    //     try {

    //         const stream = await navigator.mediaDevices.getUserMedia({
    //             audio: true
    //         });

    //         // BETTER COMPATIBILITY
    //         const recorder = new MediaRecorder(stream);

    //         const audioChunks = [];

    //         recorder.ondataavailable = (event) => {
    //             if (event.data.size > 0) {
    //                 audioChunks.push(event.data);
    //             }
    //         };

    //         recorder.onstop = () => {

    //             const audioBlob = new Blob(audioChunks, {
    //                 type: "audio/webm"
    //             });

    //             const audioFile = new File(
    //                 [audioBlob],
    //                 `recording-${Date.now()}.webm`,
    //                 {
    //                     type: "audio/webm"
    //                 }
    //             );

    //             const audioUrl = URL.createObjectURL(audioFile);

    //             fileReady(audioFile, audioUrl);
    //         };

    //         recorder.start();

    //         setMediaRecorder(recorder);
    //         setRecording(true);

    //     } catch (error) {

    //         console.error("Microphone access error:", error);
    //         setRecording(false);
    //     }
    // };
    return (
        <button className="text-gray-400 hover:text-gray-300 relative cursor-pointer w-6"
            onClick={onMicrophoneClick}
        >
            {recording && <StopCircleIcon className="w-6 h-6 text-red-600" />}
            {!recording && <MicrophoneIcon className="w-6 h-6" />}
        </button>
    );
};

export default AudioRecorder;
