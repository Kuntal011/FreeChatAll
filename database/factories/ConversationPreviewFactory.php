<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ConversationPreviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'user_id' => User::factory(),
            'type' => 'user',
            // 'name' => fake()->name(),
            // 'avatar' => null,
            // 'last_message' => fake()->sentence(),
            // 'last_message_date' => now(),
            // 'role' => 'member',
            // 'can_send_messages' => true, 
        ];
    }
}
