<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\Competition;
use App\Models\Event;
use App\Models\MediaPartner;
use App\Models\Sponsor;
use App\Models\Timeline;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat satu user
        User::factory()->create();

        // Buat satu event
        $event = Event::factory()->create();

        // Buat beberapa media partner terkait dengan event ini
        MediaPartner::factory(20)->create(['event_id' => $event->id]);

        // Buat beberapa sponsor terkait dengan event ini
        Sponsor::factory(20)->create(['event_id' => $event->id]);

        // Buat beberapa kompetisi yang terkait dengan event ini
        $competitions = Competition::factory(20)->create(['event_id' => $event->id]);

        foreach ($competitions as $competition) {
            // Buat achievement terkait dengan competition
            Achievement::factory(3)->create(['competition_id' => $competition->id]);

            // Buat timeline terkait dengan competition
            Timeline::factory(3)->create(['competition_id' => $competition->id]);
        }
    }
}
