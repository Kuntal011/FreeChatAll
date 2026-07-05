<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        // 👥 1. Create the base User pool first
        User::factory(10)->create();

        // 👤 2. IMMEDIATELY update User 1's profile info
        // Doing this first ensures your MessageFactory pulls the correct user details for the previews cache
        User::query()->where('id', 1)->update([
            'name' => 'kuntal mondal',
            'email' => 'kuntal@gmail.com',
        ]);
        User::query()->where('id', 2)->update([
            'name' => 'test account',
            'email' => 'test@test.com',
        ]);

        // 👑 3. Spawn Groups with Owner ID 1
        Group::factory(4)->create([
            'owner_id' => 1,
        ]);

        // 🔗 4. Attach memberships with correct admin flags upfront
        // This keeps you from needing extra foreach/sync loops afterwards
        Group::find(1)->members()->attach([
            1 => ['role' => 'admin'],
            2 => ['role' => 'member'],
            3 => ['role' => 'member'],
            4 => ['role' => 'member'],
        ]);

        Group::find(2)->members()->attach([
            1 => ['role' => 'admin'],
            5 => ['role' => 'member'],
            6 => ['role' => 'member'],
            7 => ['role' => 'member'],
        ]);

        Group::find(3)->members()->attach([
            1 => ['role' => 'admin'],
            8 => ['role' => 'member'],
            9 => ['role' => 'member'],
            10 => ['role' => 'member'],
        ]);

        Group::find(4)->members()->attach([
            1 => ['role' => 'admin'],
            5 => ['role' => 'member'],
            8 => ['role' => 'member'],
            10 => ['role' => 'member'],
        ]);

        // 🚀 5. Generate message history logs
        // This triggers your factory's afterCreating hook to build flawless previews
        Message::factory(10000)->create();
    }
}
