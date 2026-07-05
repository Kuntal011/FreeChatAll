// // services/ChatEventDispatcher.js
// import { eventBus } from "@/EventBus";

// class ChatEventDispatcher {
//     static EVENTS = {
//         UPLOAD_PROGRESS: "chat.message.upload.progress",
//     };

//     static pushUploadProgress(progress) {
//         eventBus.emit(this.EVENTS.UPLOAD_PROGRESS, {
//             progress,
//         });
//     }

//     static listenUploadProgress(callback) {
//         return eventBus.on(
//             this.EVENTS.UPLOAD_PROGRESS,
//             ({ progress }) => {
//                 callback(progress);
//             },
//         );
//     }
// }

// export default ChatEventDispatcher;