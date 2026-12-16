<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    // Veřejný seznam zobrazuje pouze publikované budoucí akce.
    public function index(Request $request)
    {
        $filters = $request->validate([
            'month' => 'nullable|date_format:Y-m',
            'location' => 'nullable|string|max:255',
        ]);

        $month = $filters['month'] ?? '';
        $location = $filters['location'] ?? '';

        // Načteme rovnou i počet registrací, abychom nemuseli dotazovat každou akci zvlášť.
        $query = Event::publicUpcoming()->withCount('registrations');

        // Filtr podle vybraného měsíce a roku.
        if ($month !== '') {
            $start = Carbon::createFromFormat('!Y-m', $month);
            $query->where('starts_at', '>=', $start)
                  ->where('starts_at', '<', $start->copy()->addMonth());
        }

        // Filtr podle místa (výběr přesného města).
        if ($location !== '') {
            $query->where('location', $location);
        }

        $events = $query->orderBy('starts_at')->get();

        // Nabídka míst obsahuje pouze místa skutečně veřejných budoucích akcí.
        $locations = Event::publicUpcoming()->select('location')
            ->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'locations', 'month', 'location'));
    }

    // Přehled pro správu všech akcí, včetně konceptů a minulých akcí.
    public function manage()
    {
        $events = Event::withCount('registrations')->orderByDesc('starts_at')->get();

        return view('admin.events.index', compact('events'));
    }

    // Zobrazí formulář pro přidání nové akce.
    public function create()
    {
        $event = new Event(['capacity' => 10, 'published' => false]);

        return view('events.create', compact('event'));
    }

    // Ověří formulář a uloží novou akci.
    public function store(Request $request)
    {
        Event::create($this->validateEvent($request));

        return redirect()->route('admin.events.index')
            ->with('success', 'Akce byla vytvořena.');
    }

    // Veřejný detail. Skryté a minulé akce zde nejsou dostupné.
    public function show(Event $event)
    {
        abort_unless($event->isPublicUpcoming(), 404);

        $event->loadCount('registrations');

        return view('events.show', compact('event'));
    }

    // Načte formulář pro úpravu libovolné akce ve správě.
    public function edit(Event $event)
    {
        $event->loadCount('registrations');

        return view('events.edit', compact('event'));
    }

    // Uloží změny; kapacitu nelze snížit pod počet již přihlášených.
    public function update(Request $request, Event $event)
    {
        $data = $this->validateEvent($request);

        DB::transaction(function () use ($event, $data) {
            // První operace je zápis: SQLite zamkne zápisy do databáze.
            // Registrace a změny kapacity tak nemohou překročit limit současně.
            DB::table('events')->where('id', $event->id)
                ->update(['id' => DB::raw('id')]);

            $current = Event::findOrFail($event->id);

            if ($data['capacity'] < $current->registrations()->count()) {
                throw ValidationException::withMessages([
                    'capacity' => 'Kapacita nesmí být menší než počet již registrovaných návštěvníků.',
                ]);
            }

            $current->update($data);
        }, 3);

        return redirect()->route('admin.events.index')
            ->with('success', 'Akce byla upravena.');
    }

    // Smaže akci i její registrace díky cizímu klíči s cascadeOnDelete.
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Akce byla odstraněna.');
    }

    // Společná serverová validace pro vytvoření i úpravu.
    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'starts_at' => 'required|date',
            'capacity' => 'required|integer|min:1|max:2147483647',
            'published' => 'sometimes|boolean',
        ], [
            'title.required' => 'Zadejte název akce.',
            'title.max' => 'Název může mít nejvýše 255 znaků.',
            'location.required' => 'Zadejte místo konání.',
            'location.max' => 'Místo může mít nejvýše 255 znaků.',
            'starts_at.required' => 'Zadejte datum a čas konání.',
            'starts_at.date' => 'Datum a čas konání nejsou platné.',
            'capacity.required' => 'Zadejte kapacitu.',
            'capacity.integer' => 'Kapacita musí být celé číslo.',
            'capacity.min' => 'Kapacita musí být nejméně 1.',
            'capacity.max' => 'Kapacita je příliš vysoká.',
            'published.boolean' => 'Stav publikace musí být ano nebo ne.',
        ]);

        // Nezaškrtnutý checkbox znamená nepublikovanou akci.
        $data['published'] = $request->boolean('published');

        return $data;
    }
}
