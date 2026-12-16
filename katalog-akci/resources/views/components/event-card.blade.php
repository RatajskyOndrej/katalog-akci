@props(['event'])

{{-- Responzivní znovupoužitelná Blade komponenta jedné akce. --}}
@php
    $remaining = $event->remainingCapacity();
    $taken = $event->capacity - $remaining;
    $percent = $event->capacity > 0 ? round($taken / $event->capacity * 100) : 0;
@endphp

<article class="event-card">
    <div class="card-top">
        {{-- Velký kalendářový blok s datem konání. --}}
        <div class="date-tile" aria-label="{{ $event->starts_at->format('d.m.Y') }}">
            <span>{{ $event->starts_at->format('d') }}</span>
            <small>{{ $event->starts_at->locale('cs')->translatedFormat('M') }}</small>
        </div>
        @if ($remaining > 0)
            <span class="pill available">Volná místa</span>
        @else
            <span class="pill full">Obsazeno</span>
        @endif
    </div>

    <div class="card-content">
        <div class="event-meta">{{ $event->starts_at->format('H:i') }} <span>·</span> {{ $event->location }}</div>
        <h2>{{ $event->title }}</h2>
        <p class="muted">{{ $event->starts_at->format('d. m. Y') }}</p>
    </div>

    {{-- Přehled zbývající kapacity a grafické znázornění obsazenosti. --}}
    <div class="card-capacity">
        <div class="capacity-line">
            <span>Volná kapacita</span>
            <strong>{{ $remaining }} / {{ $event->capacity }}</strong>
        </div>
        <div class="progress" role="progressbar" aria-label="Obsazenost" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
            <span @class(['progress-fill', 'is-full' => $remaining === 0]) style="width: {{ $percent }}%"></span>
        </div>
        <a class="button button-outline card-link" href="{{ route('events.show', $event) }}">Detail akce <span aria-hidden="true">↗</span></a>
    </div>
</article>
