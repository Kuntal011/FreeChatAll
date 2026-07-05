import { useEventBus } from "@/EventBus";
import { useEffect, useState } from "react";
import { v4 as uuidv4 } from "uuid";

const Toast = ({ message }) => {

    const { on } = useEventBus();
    const [toasts, setToasts] = useState([])

    useEffect(()=>{
     on('toast.show',(message)=>{
        const uuid = uuidv4();

        setToasts((oldToasts)=>[...oldToasts,{message,uuid}])

        setTimeout(()=>{
            setToasts((oldToasts)=> oldToasts.filter((toast)=> toast.uuid !== uuid));
        },3000)
     })

    },[on])


    return (
        <div className="toast min-w-[240px] w-full xs:w-auto lg:w-[50%] z-50">
            {toasts.map((toast, index) => (

                <div className="alert alert-success py-3 px-4 text-gray-100 rounded-md capitalize flex justify-center"
                 key={toast.uuid}
                >
                    <span>{toast.message}</span>
                </div>

            ))}
        </div>
    );

}

export default Toast