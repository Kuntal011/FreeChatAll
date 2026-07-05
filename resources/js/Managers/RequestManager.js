// import ChatEventDispatcher from "@/ChatEventDispatcher";
// import axios from "axios";

// class RequestManager {
    
//     static handleRequest(request) {
//         return request
//             .then((response) => ({
//                 success: true,
//                 data: response.data,
//                 error: null,
//             }))
//             .catch((error) => ({
//                 success: false,
//                 data: null,
//                 error: {
//                     status: error?.response?.status,
//                     message: error?.response?.data?.message ?? error.message,
//                     errors: error?.response?.data?.errors ?? null,
//                 },
//             }));
//     }

//     static sendMessage(formData, onProgress = () => {}) {
//         return this.handleRequest(
//             axios.post(route("message.store"), formData, {
//                 onUploadProgress: (progressEvent) => {
//                     if (progressEvent.total) {
//                         const percent = Math.round(
//                             (progressEvent.loaded * 100) / progressEvent.total,
//                         );

//                         ChatEventDispatcher.pushUploadProgress(progress);
//                     }
//                 },
//             }),
//         );
//     }

//     static deleteMessage(id) {
//         return this.handleRequest(axios.delete(route("message.destroy", id)));
//     }

//     static loadOlderMessages(data) {
//         return this.handleRequest(
//             axios.get(route("message.loadOlderMessages", data)),
//         );
//     }
// }

// export default RequestManager;
