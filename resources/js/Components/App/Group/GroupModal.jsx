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
import TextInput from "@/Components/TextInput";


const GroupModal = ({ show = false, onClose = () => {} }) => {
    const page = usePage();
    const conversations = page.props.conversations;
    const { on, emit } = useEventBus();
    const [group, setGroup] = useState({});

    const { data, setData, processing, reset, post, put, errors } = useForm({
        id: "",
        name: "",
        description: "",
        user_ids: [],
    });

    const users = conversations.filter((c) => !c.is_group);

    const createOrUpdategroup = (e) => {
        e.preventDefault();

        if (group.id) {
            put(route("group.update", Number(group.id)), {
                onSuccess: () => {
                    closeModel();
                    emit("toast.show", `Group '${data.name}' was updated`);
                },
            });
            return;
        }
        post(route("group.store"), {
            onSuccess: () => {
                closeModel();
                emit("toast.show", `Group '${data.name}' was created`);
            },
        });
    };

    const closeModel = () => {
        onClose();
        reset();
        // setGroup({});
    };

    useEffect(() => {
        return on("GroupModel.show", (group) => {
            // debugger;
            if (!group) {
                reset();
                setGroup({});
                return;
            }

            setData({
                id: group.id,
                name: group.name,
                description: group.description,
                user_ids: group.users
                    .filter((u) => Number(group.owner_id) !== Number(u.id))
                    .map((u) => Number(u.id)),
            });
            setGroup(group);
        });
    }, [on]);

    return (
        <Modal show={show} onClose={closeModel}>
            <form
                onSubmit={createOrUpdategroup}
                className="p-6 overflow-y-auto"
            >
                <h2 className="text-xl font-medium text-gray-900 dark:text-gray-100">
                    {group.id ? `Edit group ${group.name}` : `Creat new group`}
                </h2>
                <div className="mt-8">
                    <InputLabel htmlFor="name" value="Name" />
                    <TextInput
                        id="name"
                        className="mt-1 block w-full"
                        value={data.name}
                        disabled={!!group.id}
                        onChange={(e) => setData("name", e.target.value)}
                        required
                        isFocused
                    />

                    <InputError className="mt-2" message={errors.name} />
                </div>

                <div className="mt-4">
                    <InputLabel htmlFor="description" value="Description" />
                    <TextAreaInput
                        id="description"
                        rows="3"
                        className="mt-1 block w-full"
                        value={data.description || ""}
                        // disabled={!!group.id}
                        onChange={(e) => setData("description", e.target.value)}
                        required
                        isFocused
                    />

                    <InputError className="mt-2" message={errors.description} />
                </div>

                <div className="mt-4">
                    <InputLabel value="Select users" />

                    <UserPicker
                        value={users.filter(
                            (u) =>
                                Number(group.owner_id) !== Number(u.id) &&
                                data.user_ids.includes(u.id),
                        )}
                        options={users}
                        onSelect={(users) =>
                            setData(
                                "user_ids",
                                users.map((u) => u.id),
                            )
                        }
                    />
                    <InputError className="mt-2" message={errors.user_ids} />
                </div>

                <div className="mt-6 flex justify-end">
                    <SecondaryButton onClick={closeModel}>
                        Cancel
                    </SecondaryButton>
                    <PrimaryButton className="ms-3" disabled={processing}>
                        {group.id ? "Update" : "Create"}
                    </PrimaryButton>
                </div>
            </form>
        </Modal>
    );
};

export default GroupModal;
