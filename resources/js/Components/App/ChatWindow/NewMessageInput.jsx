import React, { useState, useEffect, useRef } from "react";

function NewMessageInput({ value, onChange, onSend }) {

    const input = useRef(null);

    const onInputKeyDown = (ev) => {
        if (ev.key === "Enter" && !ev.shiftKey) {
            ev.preventDefault();
            onSend();
        }
    };

    const handleChange = (ev) => {
        onChange(ev);

        setTimeout(() => {
            adjustHeight();
        }, 10);
    };

    const adjustHeight = () => {
        input.current.style.height = "auto";
        input.current.style.height =
            input.current.scrollHeight + 1 + "px";
    };

    useEffect(() => {
        adjustHeight();
    }, [value]);

    return (
        <textarea
            ref={input}
            value={value}
            rows={1}
            placeholder="Type your message here..."
            onKeyDown={onInputKeyDown}
            onChange={handleChange}
            className="
            w-full
            resize-none
            overflow-hidden
            max-h-40
            px-4
            py-3
            border
            border-slate-700
            rounded-l-xl
            bg-slate-800
            text-slate-100
            placeholder:text-slate-400
            focus:outline-none
            focus:border-blue-500
            leading-6"
        />
    );
}

export default NewMessageInput;