@extends('layouts.app')

@section('title', 'Správa akcí')

@section('content')
<div class="page-heading">
    <div>
        <p class="kicker">Správa katalogu</p>
        <h1>Všechny akce</h1>
        <p class="muted">Publikované akce, koncepty i ukončené termíny.</p>
    </div>
    <a class="button button-primary" href="{{ route('events.create') }}">+ Nová akce</a>
</div>

<div class="summary-grid">
    <div class="summary"><span>Celkem akcí</span><strong>{{ $events->count() }}</strong></div>
    <div class="summary"><span>Veřejné budoucí akce</span><strong>{{ $events->filter(fn ($event) => $event->isPublicUpcoming())->count() }}</strong></div>
    <div class="summary"><span>Registrovaní návštěvníci</span><strong>{{ $events->sum('registrations_count') }}</strong></div>
</div>

<div class="table-panel">
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Akce</th><th>Termín</th><th>Stav</th><th>Obsazenost</th><th>Správa</th></tr>
            </thead>
            <tbody>
            @forelse ($events as $event)
                <tr>
                    <td><strong>{{ $event->title }}</strong><small>{{ $event->location }}</small></td>
                    <td>{{ $event->starts_at->format('d. m. Y') }}<small>{{ $event->starts_at->format('H:i') }}</small></td>
                    <td>
                        {{-- Stav není rozlišován jen barvou, ale také textem. --}}
                        @if (!$event->published)
                            <span class="pill draft">Koncept</span>
                        @elseif (!$event->starts_at->isFuture())
                            <span class="pill past">Proběhla</span>
                        @else
                            <span class="pill available">Publikováno</span>
                        @endif
                    </td>
                    <td>{{ $event->registrations_count }} / {{ $event->capacity }}</td>
                    <td>
                        <div class="table-actions">
                            @if ($event->isPublicUpcoming())
                                <a class="button button-small button-outline" href="{{ route('events.show', $event) }}">Detail</a>
                            @endif
                            <a class="button button-small button-outline" href="{{ route('events.edit', $event) }}">Upravit</a>
                            <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Opravdu smazat akci a všechny její registrace?')">
                                @csrf
                                @method('DELETE')
                                <button class="button button-small button-danger" type="submit">Smazat</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td class="empty-cell" colspan="5">Zatím nebyla vytvořena žádná akce.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
