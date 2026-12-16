<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    // Povinný test duplicity: stejný e-mail na stejné akci je zamítnut.
    public function test_duplicate_email_is_rejected_for_same_event(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);

        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novak', 'email' => 'jan@example.com',
        ])->assertRedirect(route('events.show', $event));

        // Normalizace e-mailu zabrání obejití pomocí velkých písmen.
        $this->post(route('registrations.store', $event), [
            'name' => 'Jan Novak', 'email' => 'JAN@example.com',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);

        // Na jiné akci je stejný e-mail dovolen.
        $other = Event::factory()->create();
        $this->post(route('registrations.store', $other), [
            'name' => 'Jan Novak', 'email' => 'jan@example.com',
        ])->assertRedirect(route('events.show', $other));

        $this->assertDatabaseCount('registrations', 2);
    }

    // Povinný test plné kapacity - ani přímý POST nesmí přidat další registraci.
    public function test_full_event_closes_registration(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);

        $this->post(route('registrations.store', $event), [
            'name' => 'Prvni navstevnik', 'email' => 'prvni@example.com',
        ])->assertRedirect(route('events.show', $event));

        $this->assertSame(0, $event->fresh()->remainingCapacity());

        $this->get(route('events.show', $event))->assertOk()
            ->assertSee('Registrace uzavřena')->assertDontSee('Registrovat se');

        $this->post(route('registrations.store', $event), [
            'name' => 'Druhy navstevnik', 'email' => 'druhy@example.com',
        ])->assertSessionHasErrors('capacity');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_registration_validates_email_and_name(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), [
            'name' => '', 'email' => 'neni-email',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_registration_stores_data_and_reduces_remaining_capacity(): void
    {
        $event = Event::factory()->create(['capacity' => 3]);

        $this->post(route('registrations.store', $event), [
            'name' => 'Eva Novakova', 'email' => 'eva@example.com',
        ])->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id, 'name' => 'Eva Novakova', 'email' => 'eva@example.com',
        ]);

        $registration = $event->registrations()->firstOrFail();
        $this->assertNotNull($registration->registered_at);
        $this->assertSame(2, $event->fresh()->remainingCapacity());
    }
}
