<?php

namespace Database\Factories;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversation>
 */
class ConversationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ids = User::pluck('id');

        [$id1, $id2] = $ids->random(2)->all();

        return [
            'user_id_1' => min($id1, $id2),
            'user_id_2' => max($id1, $id2),
        ];
    }
}
