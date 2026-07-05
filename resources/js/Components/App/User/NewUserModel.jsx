import TextAreaInput from "@/Components/TextAreaInput";
import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import Model from "@/Components/Modal";
import SecondaryButton from "@/Components/SecondaryButton";
import PrimaryButton from "@/Components/PrimaryButton";
import UserPicker from "@/Components/App/Group/UserPicker";
import { useForm, usePage } from "@inertiajs/react";
import { useEventBus } from "@/EventBus";
import { useEffect, useState } from "react";
import Modal from "@/Components/Modal";
import TextInput from "../../TextInput";
import Checkbox from "../../Checkbox";

const NewUserModel = ({ show = false, onClose = () => {} }) => {
    // const page = usePage();
    const { emit } = useEventBus();

    const { data, setData, processing, reset, post, errors } = useForm({
        id: "",
        name: "",
        email: "",
        is_admin: false,
    });

    const submit = (e) => {
        e.preventDefault();

        post(route("user.store"), {
            onSuccess: () => {
                closeModel();
                emit("toast.show", `User '${data.name}' was created`);
            },
        });
    };

    const closeModel = () => {
        onClose();
        reset();
        // setGroup({});
    };

    // useEffect(() => {
    //     return on("GroupModel.show", (group) => {
    //         // debugger;
    //         if (!group) {
    //             reset();
    //             setGroup({});
    //             return;
    //         }

    //         setData({
    //             id: group.id,
    //             name: group.name,
    //             description: group.description,
    //             user_ids: group.users
    //                 .filter((u) => Number(group.owner_id) !== Number(u.id))
    //                 .map((u) => Number(u.id)),
    //         });
    //         setGroup(group);
    //     });
    // }, [on]);

    return (
        <Modal show={show} onClose={closeModel}>
            <form onSubmit={submit} className="p-6 overflow-y-auto">
                <h2 className="text-xl font-medium text-gray-900 dark:text-gray-100">
                    {/* {group.id ? `Edit group ${group.name}` : `Creat new group`} */}
                    Create New User
                </h2>
                <div className="mt-8">
                    <InputLabel htmlFor="name" value="Name" />
                    <TextInput
                        id="name"
                        className="mt-1 block w-full"
                        value={data.name}
                        onChange={(e) => setData("name", e.target.value)}
                        required
                        isFocused
                    />
                    <InputError className="mt-2" message={errors.name} />
                </div>

                <div className="mt-8">
                    <InputLabel htmlFor="email" value="Email" />
                    <TextInput
                        id="email"
                        className="mt-1 block w-full"
                        value={data.email}
                        onChange={(e) => setData("email", e.target.value)}
                        required
                    />
                    <InputError className="mt-2" message={errors.email} />
                </div>

                <div className="mt-4 block">
                    <label className="flex items-center">
                        <Checkbox
                            name="is_admin"
                            checked={data.is_admin}
                            onChange={(e) =>
                                setData("is_admin", e.target.checked)
                            }
                        />
                        <span className="ms-2 text-sm text-gray-600 dark:text-gray-400">
                            Admin User
                        </span>
                    </label>
                    <InputError className="mt-2" message={errors.is_admin} />
                </div>

                <div className="mt-6 flex justify-end">
                    <SecondaryButton onClick={closeModel}>
                        Cancel
                    </SecondaryButton>
                    <PrimaryButton className="ms-3" disabled={processing}>
                        {/* {group.id ? "Update" : "Create"} */}
                        Create
                    </PrimaryButton>
                </div>
            </form>
        </Modal>
    );
};

export default NewUserModel;
