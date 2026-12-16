<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCatalogTest extends TestCase
{
    // Každý test má čistou SQLite databázi v paměti.
    use RefreshDatabase;

    // Povinný test neveřejné akce a doplňková kontrola minulých akcí.
    public function test_public_catalog_excludes_unpublished_and_past_events(): void
    {
        $visible = Event::factory()->create(['title' => 'Verejny workshop']);
        $hidden = Event::factory()->unpublished()->create(['title' => 'Skryty koncept']);
        $past = Event::factory()->past()->create(['title' => 'Minula akce']);

        $this->get(route('events.index'))->assertOk()
            ->assertSee($visible->title)->assertDontSee($hidden->title)->assertDontSee($past->title);

        $this->get(route('events.show', $visible))->assertOk();
        $this->get(route('events.show', $hidden))->assertNotFound();
        $this->get(route('events.show', $past))->assertNotFound();

        // Přímé odeslání registračního požadavku nesmí obejít omezení.
        $this->post(route('registrations.store', $hidden), ['name' => 'Test', 'email' => 'test@example.com'])
            ->assertNotFound();
        $this->post(route('registrations.store', $past), ['name' => 'Test', 'email' => 'test@example.com'])
            ->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    // Automatická kontrola vytvoření, úpravy, zobrazení a smazání akce.
    public function test_event_crud(): void
    {
        $data = [
            'title' => 'Nova akce',
            'location' => 'Zlín',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 20,
            'published' => '1',
        ];

        $this->get(route('events.create'))->assertOk();
        $this->post(route('events.store'), $data)->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', ['title' => 'Nova akce', 'location' => 'Zlín', 'capacity' => 20, 'published' => 1]);

        $event = Event::where('title', 'Nova akce')->firstOrFail();

        $this->get(route('admin.events.index'))->assertOk()->assertSee('Nova akce');
        $this->get(route('events.show', $event))->assertOk();
        $this->get(route('events.edit', $event))->assertOk();

        $data['title'] = 'Upravena akce';
        $data['published'] = '0';
        $this->put(route('events.update', $event), $data)->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Upravena akce', 'published' => 0]);

        $this->delete(route('events.destroy', $event))->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_event_validates_required_fields_capacity_and_date(): void
    {
        $this->post(route('events.store'), [
            'title' => '', 'location' => '', 'capacity' => 0,
            'starts_at' => 'neplatne datum', 'published' => 1,
        ])->assertSessionHasErrors(['title', 'location', 'capacity', 'starts_at']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_catalog_filters_by_month_and_location(): void
    {
        $next = now()->startOfMonth()->addMonth()->addDays(3);
        $matching = Event::factory()->create(['title' => 'Spravna akce', 'location' => 'Zlín', 'starts_at' => $next]);
        $wrongPlace = Event::factory()->create(['title' => 'Jine mesto', 'location' => 'Brno', 'starts_at' => $next]);
        $wrongMonth = Event::factory()->create(['title' => 'Jiny mesic', 'location' => 'Zlín', 'starts_at' => $next->copy()->addMonth()]);

        $this->get(route('events.index', ['month' => $next->format('Y-m'), 'location' => 'Zlín']))
            ->assertOk()->assertSee($matching->title)
            ->assertDontSee($wrongPlace->title)->assertDontSee($wrongMonth->title);
    }

    public function test_capacity_cannot_be_reduced_below_existing_registrations(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);
        Registration::factory()->count(2)->for($event)->create();

        $this->put(route('events.update', $event), [
            'title' => $event->title, 'location' => $event->location,
            'starts_at' => $event->starts_at->format('Y-m-d\TH:i'),
            'capacity' => 1, 'published' => 1,
        ])->assertSessionHasErrors('capacity');

        $this->assertEquals(5, $event->fresh()->capacity);
    }

    public function test_deleting_event_also_deletes_registrations(): void
    {
        $event = Event::factory()->create();
        Registration::factory()->for($event)->create();

        $this->delete(route('events.destroy', $event))->assertRedirect();
        $this->assertDatabaseMissing('registrations', ['event_id' => $event->id]);
    }
}
