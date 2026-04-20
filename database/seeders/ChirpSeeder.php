<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class ChirpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $minimumUserCount = 3;
        $existingUserCount = User::query()->count();

        if ($existingUserCount < $minimumUserCount) {
            User::factory($minimumUserCount - $existingUserCount)->create();
        }

        $users = User::query()->get();

        $chirps = [
            'Starting the day with coffee and clean commits.',
            'Tiny refactors still count as progress.',
            'Debugging is just detective work with extra tabs.',
            'Shipping small improvements beats waiting for perfect.',
            'Today feels like a good day to build something fun.',
            'One more chirp before I get back to coding.',
        ];

        foreach ($chirps as $message) {
            $users->random()->chirps()->create([
                'message' => $message,
                'created_at' => now()->subDays(random_int(1, 30)),
            ]);
        }
    }
}
