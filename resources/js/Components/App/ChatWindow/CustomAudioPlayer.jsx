import { PauseCircleIcon, PlayCircleIcon } from "@heroicons/react/24/solid";
import React, { useState, useRef } from "react";


const CustomAudioPlayer = ({ file, showVolume = true }) => {

    const audioRef = useRef(null);
    const [isPlaying, setIsPlaying] = useState(false);
    const [volume, setVolume] = useState(1);
    const [duration, setDuration] = useState(0);
    const [currentTime, setCurrentTime] = useState(0);


    const togglePlayPause = () => {

        const audio = audioRef.current;
        if (isPlaying) {
            audio.pause();
        } else {
            setDuration(audio.duration);
            audio.play();
        }
        setIsPlaying(!isPlaying);
    };
    const handleVolumeChange = (e) => {
        const newVolume = parseFloat(e.target.value);
        audioRef.current.volume = newVolume;
        setVolume(newVolume);
    };
    const handleTimeUpdate = () => {
        setDuration(audioRef.current.duration);
        setCurrentTime(audioRef.current.currentTime);
    };

    const handelLoadedMetadata = () => {
        setDuration(audioRef.current.duration);
    };

    const handleSeekChange = (e) => {
        const newTime = parseFloat(e.target.value);
        audioRef.current.currentTime = newTime;
        setCurrentTime(newTime);
    };

    return (
        <div className="flex items-center gap-2 py-2 px-3 rounded-md bg-slate-800 w-full">
            <audio
                ref={audioRef}
                src={file.url}
                onTimeUpdate={handleTimeUpdate}
                onLoadedMetadata={handelLoadedMetadata}
                onEnded={() => {
                    setIsPlaying(false);
                    setCurrentTime(0);
                }}
                className="hidden"
            />
            <button onClick={togglePlayPause} className="text-gray-100">
                {isPlaying && <PauseCircleIcon className="w-8 h-8 text-gray-400" />}
                {!isPlaying && <PlayCircleIcon className="w-8 h-8 text-gray-400" />}
            </button>
            {showVolume && (
                <input
                    type="range"
                    min="0"
                    max="1"
                    step="0.01"
                    value={volume}
                    onChange={handleVolumeChange}
                    className=""
                />
            )}
            <input
                type="range"
                min="0"
                max={duration}
                step="0.01"
                value={currentTime}
                onChange={handleSeekChange}
                className="flex-1"
            />
            {/* <div className="text-sm text-gray-400">
                {new Date(currentTime * 1000).toISOString().substr(14, 5)} / {new Date(duration * 1000).toISOString().substr(14, 5)}
            </div> */}

        </div>
    );
}
export default CustomAudioPlayer;