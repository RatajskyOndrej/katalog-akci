<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    protected $model = Event::class;

    // Výchozí testovací akce je publikovaná a bude se teprve konat.
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['IT workshop', 'Výstava fotografií', 'Deskové hry', 'Přednáška o přírodě']),
            'location' => fake()->randomElement(['Zlín', 'Brno', 'Olomouc', 'Praha']),
            'starts_at' => now()->addDays(fake()->numberBetween(2, 60))->setTime(16, 0),
            'capacity' => fake()->numberBetween(5, 50),
            'published' => true,
        ];
    }

    // Nepublikovaná varianta se hodí pro automatické testy.
    public function unpublished(): static
    {
        return $this->state(fn (array $attributes) => ['published' => false]);
    }

    // Akce, která už proběhla.
    public function past(): static
    {
        return $this->state(fn (array $attributes) => ['starts_at' => now()->subDay()]);
    }
}
