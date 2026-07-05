<?php

// namespace Database\Factories;

// use App\Models\Conversation;
// use App\Models\ConversationPreview;
// use App\Models\Group;
// use App\Models\Message;
// use App\Models\User;
// use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
// class MessageFactory extends Factory
// {
//     /**
//      * Define the model's default state.
//      *
//      * @return array<string, mixed>
//      */

//     public function definition(): array
//     {
//         $bool = fake()->boolean();

//         $receiver = null;
//         $conversation = null;
//         $group = null;

//         if ($bool) {

//             $sender = User::inRandomOrder()->value('id');
//             $receiver = User::inRandomOrder()->value('id');

//             while ($sender === $receiver) {
//                 $receiver = User::inRandomOrder()->value('id');
//             }

//             $user1 = min($sender, $receiver);
//             $user2 = max($sender, $receiver);

//             $conversation = Conversation::firstOrCreate([
//                 'user_id_1' => $user1,
//                 'user_id_2' => $user2,
//             ])->id;

//         } else {

//             $groupModel = Group::inRandomOrder()->first();
//             $group = $groupModel->id;
//             $sender = $groupModel->users()
//                 ->inRandomOrder()
//                 ->value('users.id');
//         }

//         return [
//             'message' => fake()->sentence(20),
//             'sender_id' => $sender,
//             // 'receiver_id' => $receiver,
//             'group_id' => $group,
//             'conversation_id' => $conversation,
//             'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
//         ];
//     }

//     public function configure()
//     {
//         return $this->afterCreating(function (Message $message) {

//             // ----------------------------------------------------
//             // 💬 CASE 1: IT'S A DIRECT USER-TO-USER MESSAGE
//             // ----------------------------------------------------
//             if ($message->conversation_id) {
//                 // Update the cache pointer on the main conversation table
//                 Conversation::where('id', $message->conversation_id)
//                     ->update(['last_message_id' => $message->id]);

//                 $sender = User::find($message->sender_id);
//                 $receiver = User::find($message->receiver);

//                 if ($sender && $receiver) {
//                     // Update or create preview for Sender (looking at Receiver)
//                     ConversationPreview::updateOrCreate(
//                         ['user_id' => $sender->id, 'conversation_id' => $message->conversation_id],
//                         [
//                             'type' => 'user',
//                             'name' => $receiver->name,
//                             'avatar' => $receiver->avatar,
//                             'last_message' => $message->message,
//                             'last_message_date' => $message->created_at,
//                         ]
//                     );

//                     // Update or create preview for Receiver (looking at Sender)
//                     ConversationPreview::updateOrCreate(
//                         ['user_id' => $receiver->id, 'conversation_id' => $message->conversation_id],
//                         [
//                             'type' => 'user',
//                             'name' => $sender->name,
//                             'avatar' => $sender->avatar,
//                             'last_message' => $message->message,
//                             'last_message_date' => $message->created_at,
//                         ]
//                     );
//                 }
//             }

//             // ----------------------------------------------------
//             // 👥 CASE 2: IT'S A GROUP CHAT MESSAGE
//             // ----------------------------------------------------
//             if ($message->group_id) {
//                 // Update the cache pointer on the main groups table
//                 Group::where('id', $message->group_id)
//                     ->update(['last_message_id' => $message->id]);

//                 $groupModel = Group::with('users')->find($message->group_id);

//                 if ($groupModel) {
//                     // Update or create a preview row for EVERY member currently in that group
//                     foreach ($groupModel->users as $member) {
//                         ConversationPreview::updateOrCreate(
//                             ['user_id' => $member->id, 'group_id' => $message->group_id],
//                             [
//                                 'type' => 'group',
//                                 'name' => $groupModel->name,
//                                 'avatar' => $groupModel->avatar,
//                                 'is_admin' => (bool) $member->pivot->is_admin,
//                                 'can_send_messages' => (bool) $member->pivot->can_send_messages,
//                                 'last_message' => $message->message,
//                                 'last_message_date' => $message->created_at,
//                             ]
//                         );
//                     }
//                 }
//             }
//         });
//     }
// }

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\ConversationPreview;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $bool = fake()->boolean();

        $conversation = null;
        $group = null;

        if ($bool) {
            $sender = User::inRandomOrder()->value('id');
            $receiver = User::inRandomOrder()->value('id');

            while ($sender === $receiver) {
                $receiver = User::inRandomOrder()->value('id');
            }

            $user1 = min($sender, $receiver);
            $user2 = max($sender, $receiver);

            $conversation = Conversation::firstOrCreate([
                'user_id_1' => $user1,
                'user_id_2' => $user2,
            ])->id;

        } else {
            $groupModel = Group::inRandomOrder()->first();

            // Fallback if no groups exist yet when running tests
            if (! $groupModel) {
                $groupModel = Group::factory()->create();
            }

            $group = $groupModel->id;

            // Get a sender from the group members pool, fallback to random user if group is empty
            $sender = $groupModel->members()
                ->inRandomOrder()
                ->value('users.id') ?? User::inRandomOrder()->value('id');
        }

        return [
            'message' => fake()->sentence(20),
            'sender_id' => $sender,
            'group_id' => $group,
            'conversation_id' => $conversation,
            // 'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'created_at' =>now(),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Message $message) {

            // ----------------------------------------------------
            // 💬 CASE 1: IT'S A DIRECT USER-TO-USER MESSAGE
            // ----------------------------------------------------
            if ($message->conversation_id) {
                // Update the cache pointer on the main conversation table
                Conversation::query()->where('id', $message->conversation_id)
                    ->update(['last_message_id' => $message->id]);

                $conversationModel = Conversation::query()->find($message->conversation_id);

                if ($conversationModel) {
                    // Determine which user ID is the receiver
                    $receiverId = ($message->sender_id == $conversationModel->user_id_1)
                        ? $conversationModel->user_id_2
                        : $conversationModel->user_id_1;

                    $sender = User::query()->with('blockedUsers')->find($message->sender_id);
                    $receiver = User::query()->with('blockedUsers')->find($receiverId);

                    if ($sender && $receiver) {
                        // 🔍 Check if Sender has blocked the Receiver
                        $senderBlockedRecord = $sender->blockedUsers->firstWhere('id', $receiver->id);

                        // 🔍 Check if Receiver has blocked the Sender
                        $receiverBlockedRecord = $receiver->blockedUsers->firstWhere('id', $sender->id);

                        // 💬 Update or create preview for Sender (looking at Receiver)
                        ConversationPreview::updateOrCreate(
                            ['user_id' => $sender->id, 'conversation_id' => $message->conversation_id],
                            [
                                'type' => 'user',

                                // 🌟 Read the 'created_at' column out of the matched pivot record layout
                                // 'is_blocked_by_me_at' => $senderBlockedRecord ? $senderBlockedRecord->pivot->created_at : null,
                                // 'am_i_blocked_at' => $receiverBlockedRecord ? $receiverBlockedRecord->pivot->created_at : null,

                                // 'last_message' => $message->message,
                                // 'last_message_date' => $message->created_at,
                                'updated_at' => $message->created_at,
                            ]
                        );

                        // 💬 Update or create preview for Receiver (looking at Sender)
                        ConversationPreview::updateOrCreate(
                            ['user_id' => $receiver->id, 'conversation_id' => $message->conversation_id],
                            [
                                'type' => 'user',
                                // 🌟 Reverse context values since this layout belongs to the Receiver
                                // 'is_blocked_by_me_at' => $receiverBlockedRecord ? $receiverBlockedRecord->pivot->created_at : null,
                                // 'am_i_blocked_at' => $senderBlockedRecord ? $senderBlockedRecord->pivot->created_at : null,

                                // 'last_message' => $message->message,
                                // 'last_message_date' => $message->created_at,
                                'updated_at' => $message->created_at,
                            ]
                        );
                    }
                }
            }

            // ----------------------------------------------------
            // 👥 CASE 2: IT'S A GROUP CHAT MESSAGE
            // ----------------------------------------------------
            if ($message->group_id) {
                // Update the cache pointer on the main groups table
                Group::query()->where('id', $message->group_id)
                    ->update(['last_message_id' => $message->id]);

                $groupModel = Group::with('members')->find($message->group_id);

                if ($groupModel) {
                    // Update or create a preview row for EVERY member currently in that group
                    foreach ($groupModel->members as $member) {
                        ConversationPreview::updateOrCreate(
                            ['user_id' => $member->id, 'group_id' => $message->group_id],
                            [
                                'type' => 'group',
                                // 'name' => $groupModel->name,
                                // 'avatar' => $groupModel->avatar,
                                // 'role' => $member->pivot->role,
                                // 'can_send_messages' => (bool) $member->pivot->can_send_messages,
                                // 'last_message' => $message->message,
                                // 'last_message_date' => $message->created_at,
                                'updated_at' => $message->created_at,
                            ]
                        );
                    }
                }
            }
        });
    }
}
