<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo data jsou smyšlená. Termíny jsou relativní k dnešnímu dni.
        // Při opakovaném db:seed již existující ukázky neduplikujeme.
        $examples = [
            ['title' => 'Workshop webového designu', 'location' => 'Zlín', 'days' => 7, 'capacity' => 24, 'published' => true],
            ['title' => 'Večer deskových her', 'location' => 'Brno', 'days' => 12, 'capacity' => 16, 'published' => true],
            ['title' => 'Výstava současné fotografie', 'location' => 'Olomouc', 'days' => 20, 'capacity' => 40, 'published' => true],
            ['title' => 'Úvod do vývoje her', 'location' => 'Zlín', 'days' => 35, 'capacity' => 18, 'published' => true],
            ['title' => 'Kurz digitální grafiky', 'location' => 'Brno', 'days' => 48, 'capacity' => 2, 'published' => true],
            ['title' => 'Připravovaná přednáška', 'location' => 'Zlín', 'days' => 27, 'capacity' => 30, 'published' => false],
            ['title' => 'Minulý workshop', 'location' => 'Praha', 'days' => -5, 'capacity' => 20, 'published' => true],
        ];

        foreach ($examples as $example) {
            $event = Event::firstOrCreate(
                ['title' => $example['title'], 'location' => $example['location']],
                [
                    'starts_at' => now()->addDays($example['days'])->setTime(16, 0),
                    'capacity' => $example['capacity'],
                    'published' => $example['published'],
                ],
            );

            // Jedna plná ukázková akce demonstruje uzavřenou registraci.
            // Neovlivňujeme již existující uživatelsky upravené akce.
            if ($event->wasRecentlyCreated && $example['capacity'] === 2) {
                for ($i = 1; $i <= 2; $i++) {
                    $event->registrations()->create([
                        'name' => "Ukázkový návštěvník $i",
                        'email' => "demo$i@example.test",
                        'registered_at' => now(),
                    ]);
                }
            }

            // Ukázka nepovinné registrace vytvořené pomocí factory.
            if ($event->wasRecentlyCreated && $example['capacity'] === 24) {
                Registration::factory()->for($event)->create([
                    'name' => 'Ukázkový návštěvník',
                    'email' => 'navstevnik@example.test',
                ]);
            }
        }
    }
}
