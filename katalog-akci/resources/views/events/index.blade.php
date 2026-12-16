@extends('layouts.app')

@section('title', 'Katalog akcí')

@section('content')
<section class="hero">
    <div class="hero-copy">
        <p class="kicker">Co se bude dít</p>
        <h1>Najděte svou<br><em>další akci.</em></h1>
        <p>Objevte nadcházející workshopy, přednášky a setkání. Vyberte si termín a rezervujte si místo.</p>
    </div>
    <div class="hero-calendar" aria-hidden="true">
        <div class="calendar-header"><span></span><span></span></div>
        <div class="calendar-grid">
            @for ($i = 1; $i <= 24; $i++)
                <span @class(['calendar-day', 'marked' => in_array($i, [5, 12, 20])])>{{ $i }}</span>
            @endfor
        </div>
    </div>
</section>

{{-- GET formulář umožňuje zkopírovat odkaz na vyfiltrovaný katalog. --}}
<form class="filter-panel" method="GET" action="{{ route('events.index') }}">
    <div class="field">
        <label for="month">Měsíc konání</label>
        <input id="month" type="month" name="month" value="{{ $month }}">
    </div>
    <div class="field">
        <label for="location">Místo konání</label>
        <select id="location" name="location">
            <option value="">Všechna místa</option>
            @foreach ($locations as $place)
                <option value="{{ $place }}" @selected($location === $place)>{{ $place }}</option>
            @endforeach
        </select>
    </div>
    <button class="button button-primary" type="submit">Filtrovat akce</button>
    <a class="reset-link" href="{{ route('events.index') }}">Zrušit filtr</a>
</form>

<div class="section-heading">
    <h2>Nadcházející akce</h2>
    <span class="result-count">Nalezeno: {{ $events->count() }}</span>
</div>

{{-- Každá akce používá jednu společnou Blade komponentu. --}}
<div class="event-grid">
    @forelse ($events as $event)
        <x-event-card :event="$event" />
    @empty
        <div class="empty-state">
            <h2>Žádné akce nenalezeny</h2>
            <p>Zkuste změnit vybraný měsíc nebo místo.</p>
            <a class="button button-outline" href="{{ route('events.index') }}">Zobrazit všechny akce</a>
        </div>
    @endforelse
</div>
@endsection
