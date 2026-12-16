<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationController extends Controller
{
    // Uloží registraci návštěvníka k akci z jejího veřejného detailu.
    public function store(Request $request, Event $event)
    {
        // Skrytá ani minulá akce nesmí přijímat veřejné registrace.
        abort_unless($event->isPublicUpcoming(), 404);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc|max:255',
        ], [
            'name.required' => 'Zadejte své jméno.',
            'name.max' => 'Jméno je příliš dlouhé.',
            'email.required' => 'Zadejte e-mail.',
            'email.email' => 'Zadejte platnou e-mailovou adresu.',
            'email.max' => 'E-mail je příliš dlouhý.',
        ]);

        // Velká a malá písmena nepovažujeme za různé registrace.
        $email = mb_strtolower(trim($data['email']));

        DB::transaction(function () use ($event, $data, $email) {
            // Zápis bez změny hodnoty získá zámek ještě před kontrolou kapacity.
            // Díky tomu dva souběžné požadavky neobsadí stejné poslední místo.
            DB::table('events')->where('id', $event->id)
                ->update(['id' => DB::raw('id')]);

            $current = Event::findOrFail($event->id);
            abort_unless($current->isPublicUpcoming(), 404);

            // Duplicitní e-mail kontrolujeme jen u aktuální akce.
            if ($current->registrations()->where('email', $email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Tento e-mail je na tuto akci již registrován.',
                ]);
            }

            // Kontrola na serveru je nutná, nestačí pouze skrýt tlačítko.
            if ($current->remainingCapacity() <= 0) {
                throw ValidationException::withMessages([
                    'capacity' => 'Akce je již plně obsazena. Registrace je uzavřena.',
                ]);
            }

            // Cizí klíč event_id doplní Laravel díky vztahu automaticky.
            $current->registrations()->create([
                'name' => $data['name'],
                'email' => $email,
                'registered_at' => now(),
            ]);
        }, 3);

        return redirect()->route('events.show', $event)
            ->with('success', 'Vaše registrace byla úspěšně uložena.');
    }
}
